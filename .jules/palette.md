## 2024-05-24 - Mismatched for/id attributes in Tailwind floating labels
**Learning:** The Tailwind floating label components in this repository frequently contain mismatched `for` and `id` attributes (e.g., `<label for="floating_email">` paired with `<input id="username">`). This breaks clicking the label to focus the input, harming accessibility for screen readers and pointer devices.
**Action:** Ensure label `for` attributes are explicitly linked to their respective input `id`s to preserve accessibility. Check both `for` and `id` pairs when copying template code.
