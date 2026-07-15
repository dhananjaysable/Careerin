## 2024-06-25 - Fixing Form Label Attributes
**Learning:** Tailwind floating label components frequently contain mismatched `for` and `id` attributes in this repository (e.g., `<label for="floating_email">` paired with `<input id="email">`). This breaks accessibility as screen readers cannot associate the label with the input.
**Action:** Always ensure label `for` attributes are exactly linked to their respective input `id`s when modifying or testing forms with floating labels to preserve accessibility and proper user experience.
