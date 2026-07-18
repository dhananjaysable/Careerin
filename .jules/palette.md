## 2024-07-18 - Fix disconnected floating labels
**Learning:** Tailwind floating label components frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This breaks programmatic association, harming screen reader users and preventing the standard click-to-focus behavior.
**Action:** Always ensure `for` attributes explicitly match the input `id`s in these floating label patterns to preserve accessibility.
