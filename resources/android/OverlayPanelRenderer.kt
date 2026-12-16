package cloud.homeside.plugins.ui

import androidx.compose.foundation.BorderStroke
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.width
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.Surface
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Modifier
import androidx.compose.ui.layout.onSizeChanged
import androidx.compose.ui.platform.LocalDensity
import androidx.compose.ui.unit.IntOffset
import androidx.compose.ui.unit.IntRect
import androidx.compose.ui.unit.IntSize
import androidx.compose.ui.unit.LayoutDirection
import androidx.compose.ui.unit.dp
import androidx.compose.ui.window.Popup
import androidx.compose.ui.window.PopupPositionProvider
import androidx.compose.ui.window.PopupProperties
import com.nativephp.mobile.ui.nativerender.NativeUIBridge
import com.nativephp.mobile.ui.nativerender.NativeUINode
import com.nativephp.mobile.ui.nativerender.RenderNode
import com.nativephp.plugins.native_ui.NativeUITheme

/**
 * Level B overlay panel: draws an empty full-width anchor box and, when
 * visible, floats its children in a Popup attached exactly at the anchor's
 * bottom edge (no gap), with the anchor's width and configurable corner radii.
 * Dismissing (tap outside) reports `on_dismiss` back to PHP.
 */
object OverlayPanelRenderer {
    @Composable
    fun Render(node: NativeUINode, modifier: Modifier) {
        val p = node.props
        val visible = p.getBool("visible")
        val onDismissCb = p.getCallbackId("on_dismiss")
        val topRadius = p.getInt("corner_top", 0).coerceIn(0, 32).dp
        val bottomRadius = p.getInt("corner_bottom", 12).coerceIn(0, 32).dp

        var anchorWidthPx by remember { mutableStateOf(0) }
        var dismissed by remember { mutableStateOf(false) }
        LaunchedEffect(visible) { if (!visible) dismissed = false }

        Box(modifier.then(Modifier.fillMaxWidth()).onSizeChanged { anchorWidthPx = it.width }) {
            if (visible && !dismissed && anchorWidthPx > 0) {
                val theme = if (isSystemInDarkTheme()) NativeUITheme.dark else NativeUITheme.light
                val widthDp = with(LocalDensity.current) { anchorWidthPx.toDp() }

                Popup(
                    popupPositionProvider = AttachedBelowProvider,
                    onDismissRequest = {
                        dismissed = true
                        if (onDismissCb != 0) {
                            NativeUIBridge.sendSheetDismissEvent(onDismissCb, node.id)
                        }
                    },
                    properties = PopupProperties(focusable = true),
                ) {
                    Surface(
                        modifier = Modifier.width(widthDp),
                        shape = RoundedCornerShape(
                            topStart = topRadius,
                            topEnd = topRadius,
                            bottomStart = bottomRadius,
                            bottomEnd = bottomRadius,
                        ),
                        color = theme.surface,
                        contentColor = theme.onSurface,
                        shadowElevation = 6.dp,
                        border = BorderStroke(1.dp, theme.outlineVariant),
                    ) {
                        Column { node.children.forEach { child -> RenderNode(child) } }
                    }
                }
            }
        }
    }
}

/**
 * Places the popup immediately at the anchor's bottom edge, left-aligned and
 * clamped into the window. No gap.
 */
internal object AttachedBelowProvider : PopupPositionProvider {
    override fun calculatePosition(
        anchorBounds: IntRect,
        windowSize: IntSize,
        layoutDirection: LayoutDirection,
        popupContentSize: IntSize,
    ): IntOffset {
        val x = anchorBounds.left.coerceIn(0, (windowSize.width - popupContentSize.width).coerceAtLeast(0))
        val y = anchorBounds.bottom.coerceIn(0, (windowSize.height - popupContentSize.height).coerceAtLeast(0))

        return IntOffset(x, y)
    }
}
