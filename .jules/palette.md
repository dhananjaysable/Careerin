## 2024-05-24 - Floating Label Mismatch
**Learning:** Tailwind floating label components frequently contain mismatched `for` and `id` attributes (e.g. `for="floating_email"` but `id="username"`), breaking screen reader associations and click-to-focus accessibility.
**Action:** Always verify that the `for` attribute on a label exactly matches the `id` of its corresponding input element.
