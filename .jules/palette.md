## 2026-07-04 - Fix Mismatched Floating Labels for Accessibility
**Learning:** Tailwind floating label components frequently contain mismatched `for` and `id` attributes, detaching labels from inputs which hurts accessibility and user interaction.
**Action:** Always ensure `for` attributes on labels exactly match the `id` of their corresponding inputs when using floating label components.
