## 2024-06-13 - Improve search button accessibility in jobs.php
**Learning:** Found that absolute positioned, icon-only `<button>`s inside form `<input>` wrappers often lack both screen reader support (no `aria-label`, visible SVG without `aria-hidden`) and visible interactive styling (`focus` state) in this codebase, relying solely on absolute layout placement.
**Action:** Always ensure icon-only search buttons get an `aria-label`, `aria-hidden="true"` on the SVG icon, and have visual focus state defined via Tailwind `focus-visible:ring-2` to support keyboard navigation.
