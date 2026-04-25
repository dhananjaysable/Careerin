## 2024-05-24 - Missing ARIA labels on Icon-only Buttons
**Learning:** Found that the main search function in jobs.php used an SVG-only button without an `aria-label`, making it inaccessible to screen readers. Inputs also lacked explicit labeling.
**Action:** Always verify icon-only buttons and search inputs have appropriate `aria-label`s. Added `aria-label` to `#searchBtn` and `#searchBar`.
