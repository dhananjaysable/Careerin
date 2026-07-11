## 2024-05-24 - Fix broken floating labels on login forms
**Learning:** Tailwind floating label components in this repository frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`).
**Action:** When modifying or testing these forms, ensure label `for` attributes are explicitly linked to their respective input `id`s to preserve accessibility.
