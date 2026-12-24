package cloud.homeside.plugins.ui

import androidx.compose.foundation.background
import androidx.compose.foundation.clickable
import androidx.compose.foundation.interaction.MutableInteractionSource
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.layout.Box
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.shape.RoundedCornerShape
import androidx.compose.material3.Surface
import androidx.compose.runtime.Composable
import androidx.compose.runtime.remember
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.unit.dp
import androidx.compose.ui.window.Dialog
import androidx.compose.ui.window.DialogProperties
import com.nativephp.mobile.ui.nativerender.NativeUIBridge
import com.nativephp.mobile.ui.nativerender.NativeUINode
import com.nativephp.mobile.ui.nativerender.RenderNode
import com.nativephp.plugins.native_ui.NativeUITheme

/**
 * Level B dialog: a centred card over a dimmed scrim, hosting arbitrary EDGE
 * children. The platform's full-screen modal (native:modal) paints an opaque
 * surface over the screen; the design kit asks for a centred dialog instead.
 * Dismissing (tap outside or back) reports `on_dismiss` back to PHP.
 */
object DialogRenderer {
    @Composable
    fun Render(node: NativeUINode, modifier: Modifier) {
        val p = node.props
        val visible = p.getBool("visible")
        val dismissible = p.getBool("dismissible", true)
        val onDismissCb = p.getCallbackId("on_dismiss")
        val radius = p.getInt("corner_radius", 16).coerceIn(0, 32).dp
        val scrimAlpha = p.getInt("scrim_opacity", 50).coerceIn(0, 100) / 100f

        if (!visible) return

        val fireDismiss = {
            if (dismissible && onDismissCb != 0) {
                NativeUIBridge.sendSheetDismissEvent(onDismissCb, node.id)
            }
        }

        val theme = if (isSystemInDarkTheme()) NativeUITheme.dark else NativeUITheme.light

        Dialog(
            onDismissRequest = { fireDismiss() },
            properties = DialogProperties(
                dismissOnBackPress = dismissible,
                dismissOnClickOutside = dismissible,
                usePlatformDefaultWidth = false,
                decorFitsSystemWindows = false,
            ),
        ) {
            Box(
                modifier = Modifier
                    .fillMaxSize()
                    .background(Color.Black.copy(alpha = scrimAlpha))
                    .clickable(
                        interactionSource = remember { MutableInteractionSource() },
                        indication = null,
                        onClick = { fireDismiss() },
                    ),
                contentAlignment = Alignment.Center,
            ) {
                Surface(
                    modifier = Modifier
                        .fillMaxWidth()
                        .padding(horizontal = 20.dp),
                    shape = RoundedCornerShape(radius),
                    color = theme.surface,
                    contentColor = theme.onSurface,
                    shadowElevation = 12.dp,
                ) {
                    Box(
                        modifier = Modifier
                            .fillMaxWidth()
                            .clickable(
                                interactionSource = remember { MutableInteractionSource() },
                                indication = null,
                                onClick = {},
                            ),
                    ) {
                        Column(modifier = Modifier.fillMaxWidth()) {
                            node.children.forEach { child -> RenderNode(child) }
                        }
                    }
                }
            }
        }
    }
}
