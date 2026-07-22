## 2025-02-23 - Fix Mismatched Label Attributes in Tailwind Forms
**Learning:** Tailwind floating labels (using `peer` and `peer-focus`) can visually mask broken label-to-input linkage because the styling responds to the sibling relationship in the DOM, not the `for`/`id` attribute association.
**Action:** Always manually verify that `<label for="x">` matches `<input id="x">` when using Tailwind peer classes, as visual tests will not catch programmatically detached labels that impact screen readers and click-to-focus accessibility.
