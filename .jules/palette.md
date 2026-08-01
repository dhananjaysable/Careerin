## 2024-05-14 - Tailwind Floating Labels Input Association
**Learning:** When using Tailwind CSS floating labels (`peer` and `peer-focus` classes) for form inputs, mismatched `<label for="...">` and `<input id="...">` attributes may appear visually correct due to CSS rules. However, they programmatically detach the label, breaking accessibility (screen readers) and programmatic focus when the label is clicked.
**Action:** Always ensure the `for` attribute exactly matches the input `id` when using these floating label patterns.
