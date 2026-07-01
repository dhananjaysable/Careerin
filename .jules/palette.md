## 2024-07-01 - Tailwind Floating Label Attributes
**Learning:** The Tailwind floating label components in this app's forms frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="email">`), breaking screen reader form accessibility.
**Action:** When implementing or fixing forms using these Tailwind components, always ensure the label `for` attribute explicitly matches the corresponding input `id` attribute.
