## 2026-05-15 - Add ARIA label to icon-only buttons
**Learning:** Found an icon-only search button in `jobs.php` consisting only of an SVG missing an `aria-label`. This is an accessibility issue pattern for this app since SVGs don't provide context to screen readers automatically.
**Action:** Add `aria-label` to icon-only buttons such as search buttons to provide accessible names for screen readers without altering the visual design.
