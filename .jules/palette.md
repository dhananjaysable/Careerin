## 2024-05-24 - Floating Label Accessibility
**Learning:** The Tailwind floating label components in this repository frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This is an accessibility issue pattern specific to this app's copied components, causing screen readers to miss input labels and preventing label clicks from focusing the input.
**Action:** When implementing or fixing forms with floating labels in this app, explicitly ensure `for` attributes match the respective input `id`s.
