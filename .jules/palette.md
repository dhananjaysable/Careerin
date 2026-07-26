## 2025-02-12 - Fix Mismatched Floating Labels for Form Accessibility
**Learning:** Mismatched `for` and `id` attributes on form inputs using Tailwind floating labels (`peer` / `peer-focus`) can look visually correct while being programmatically detached. This breaks screen reader support and clickable area for focusing the input.
**Action:** Always verify that `<label for="...">` exactly matches the `<input id="...">` when using CSS-based floating labels, as visual testing alone won't catch this detachment.
