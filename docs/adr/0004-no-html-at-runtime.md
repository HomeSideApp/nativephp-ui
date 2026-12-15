# ADR-004 — Visual system without HTML at runtime

## Context

The 34 Stitch HTML files in `/home/developer/movil-app-branding` are the visual and interaction
specification. They use Tailwind CDN, Google Fonts links and arbitrary layout that does not map
1:1 onto EDGE.

## Decision

1. The HTML files are development references only. No HTML, CSS or JS from them enters the
   package runtime, the APK, or any component view.
2. Tokens are extracted offline (script, reproducible) into `design/tokens.json`, reviewed, and
   versioned. Components consume tokens through `config/native-ui.php` theme roles and explicit
   helpers, never through arbitrary Tailwind classes that `TailwindParser` does not parse.
3. WebView is prohibited as a visual solution on every platform: enforced by a static rule
   (no WebView/WKWebView/native:webview in `src/` or `resources/views`) and by an EDGE tree test
   asserting no webview element appears in package screens.
4. Fonts are bundled (OFL licences kept) and copied into the app build through a supported
   asset mechanism; nothing is fetched at runtime.
5. Pixel equality with the HTML is not a goal. Differences in typography, padding, colour and
   alignment are reviewed side by side and recorded.

## Consequences

- The gallery app must work in airplane mode after install.
- Any visual drift is fixed in tokens/components, never by embedding the reference HTML.
