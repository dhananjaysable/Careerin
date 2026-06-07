## 2026-06-07 - Broken Tailwind form labels
**Learning:** The codebase frequently has broken form labels resulting from copy-pasting Tailwind component blocks (e.g. `for="floating_email"` instead of actual input IDs like `id="email"`).
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms.
