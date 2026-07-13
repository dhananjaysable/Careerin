## 2024-05-15 - Fix Mismatched Tailwind Floating Labels
**Learning:** The Tailwind floating label components copied into this app frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This breaks keyboard accessibility and screen reader support since the label isn't correctly associated with the input.
**Action:** When adding or modifying forms using this pattern, explicitly ensure label `for` attributes exactly match their corresponding input `id`s.
