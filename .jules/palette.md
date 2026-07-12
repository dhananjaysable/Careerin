## 2024-07-12 - Mismatched Labels in Floating Form Components
**Learning:** The Tailwind floating label components in this app frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`), which breaks screen reader accessibility and label-click focusing.
**Action:** Always ensure label `for` attributes are explicitly linked to their respective input `id`s when using these floating label patterns.
