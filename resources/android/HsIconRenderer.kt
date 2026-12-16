package cloud.homeside.plugins.ui

import android.util.LruCache
import androidx.compose.foundation.Canvas
import androidx.compose.foundation.isSystemInDarkTheme
import androidx.compose.foundation.layout.requiredSize
import androidx.compose.runtime.Composable
import androidx.compose.runtime.remember
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.Color
import androidx.compose.ui.graphics.Path
import androidx.compose.ui.graphics.StrokeCap
import androidx.compose.ui.graphics.StrokeJoin
import androidx.compose.ui.graphics.drawscope.Stroke
import androidx.compose.ui.graphics.drawscope.scale
import androidx.compose.ui.graphics.vector.PathParser
import androidx.compose.ui.semantics.clearAndSetSemantics
import androidx.compose.ui.semantics.contentDescription
import androidx.compose.ui.semantics.semantics
import androidx.compose.ui.unit.dp
import com.nativephp.mobile.ui.nativerender.NativeUINode
import com.nativephp.plugins.native_ui.LocalNativeUITheme
import com.nativephp.plugins.native_ui.NativeUITokens

/**
 * Level B renderer for the hs_icon element.
 *
 * Geometry comes from the closed local catalog (HsIconCatalog, generated from
 * design/icon-map.json). Nothing is fetched, parsed from user input or drawn
 * from an arbitrary SVG: an unknown name always renders the fallback glyph.
 */
object HsIconRenderer {
    private const val VIEW_BOX = 24f
    private const val STROKE_WIDTH = 2f
    private const val MIN_SIZE = 12
    private const val MAX_SIZE = 64
    private const val DEFAULT_SIZE = 24

    private val geometryCache = LruCache<String, List<Path>>(48)

    @Composable
    fun Render(node: NativeUINode, modifier: Modifier) {
        val props = node.props
        val requested = props.getString("name", HsIconCatalog.FALLBACK)
        val name = if (HsIconCatalog.paths.containsKey(requested)) requested else HsIconCatalog.FALLBACK
        val sizeDp = props.getInt("size", DEFAULT_SIZE).coerceIn(MIN_SIZE, MAX_SIZE).dp
        val tintLight = props.getString("tint", "")
        val tintDark = props.getString("dark_tint", tintLight)
        val tint = resolveTint(if (isSystemInDarkTheme()) tintDark else tintLight, LocalNativeUITheme.current)
        val decorative = props.getBool("decorative", true)
        val label = props.getString("label", "")

        val paths = remember(name) { geometry(name) }

        val a11y = if (!decorative && label.isNotBlank()) {
            Modifier.semantics { contentDescription = label }
        } else {
            Modifier.clearAndSetSemantics { }
        }

        // requiredSize: the requested icon size always wins over parent constraints
        // (modifier.size() is only preferred; a constrained parent could shrink it).
        Canvas(modifier = modifier.then(Modifier.requiredSize(sizeDp)).then(a11y)) {
            val factor = minOf(size.width, size.height) / VIEW_BOX
            scale(factor, factor, pivot = androidx.compose.ui.geometry.Offset.Zero) {
                for (path in paths) {
                    drawPath(
                        path = path,
                        color = tint,
                        style = Stroke(
                            width = STROKE_WIDTH,
                            cap = StrokeCap.Round,
                            join = StrokeJoin.Round,
                        ),
                    )
                }
            }
        }
    }

    private fun geometry(name: String): List<Path> {
        geometryCache.get(name)?.let { return it }

        val parsed = (HsIconCatalog.paths[name] ?: HsIconCatalog.paths[HsIconCatalog.FALLBACK] ?: emptyList())
            .mapNotNull { d ->
                runCatching { PathParser().parsePathString(d).toPath() }.getOrNull()
            }

        geometryCache.put(name, parsed)

        return parsed
    }

    /** Tint is either a literal #RRGGBB(A) colour or a theme role name. */
    private fun resolveTint(tint: String, tokens: NativeUITokens): Color {
        val value = tint.trim()
        if (value.isEmpty()) {
            return tokens.onSurface
        }

        if (value.startsWith("#")) {
            return parseHex(value) ?: tokens.onSurface
        }

        // Role names are only a compatibility path: PHP resolves roles to
        // explicit light/dark hex pairs before they reach this renderer.

        return when (value) {
            "primary" -> tokens.primary
            "on-primary" -> tokens.onPrimary
            "secondary" -> tokens.secondary
            "on-secondary" -> tokens.onSecondary
            "surface" -> tokens.surface
            "on-surface" -> tokens.onSurface
            "background" -> tokens.background
            "on-background" -> tokens.onBackground
            "surface-variant" -> tokens.surfaceVariant
            "on-surface-variant" -> tokens.onSurfaceVariant
            "outline" -> tokens.outline
            "outline-variant" -> tokens.outlineVariant
            "destructive", "destructive-text" -> tokens.destructive
            "on-destructive" -> tokens.onDestructive
            "success" -> tokens.success
            "on-success" -> tokens.onSuccess
            "accent" -> tokens.accent
            "on-accent" -> tokens.onAccent
            // warning/info are not fields of mobile-ui NativeUITokens; they fall back
            // to on-surface and the limitation is documented in docs/components/hs-icon.md.
            "warning", "info" -> tokens.onSurface
            else -> tokens.onSurface
        }
    }

    private fun parseHex(value: String): Color? {
        val hex = value.removePrefix("#")
        if (hex.length != 6 && hex.length != 8) {
            return null
        }
        val parsed = hex.toLongOrNull(16) ?: return null

        return if (hex.length == 6) {
            Color(0xFF000000L or parsed)
        } else {
            Color(parsed)
        }
    }
}
