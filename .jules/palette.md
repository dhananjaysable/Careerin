## 2024-05-24 - Fix broken label associations in floating inputs
**Learning:** Tailwind CSS floating labels visually appear correct even when the `for` attribute on the label does not match the `id` on the input, leading to silently broken accessibility for screen readers.
**Action:** Always verify that `for` matches `id` exactly when using `peer` and `peer-focus` classes for form inputs, regardless of visual appearance.
