## 2024-07-17 - Fix mismatched label for attributes in floating forms
**Learning:** The Tailwind floating label components in this repository frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This breaks screen reader accessibility and prevents clicking the label to focus the input.
**Action:** Always systematically verify and explicitly link label `for` attributes to their respective input `id`s when working with or adding new form components.
