## 2024-05-24 - Mismatched 'for' and 'id' attributes in floating labels
**Learning:** The Tailwind floating label components in this repository frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This breaks accessibility, as screen readers rely on the `for` attribute to associate labels with inputs.
**Action:** When modifying or testing forms with floating labels, ensure label `for` attributes are explicitly linked to their respective input `id`s to preserve accessibility.
