## 2024-06-21 - Floating Label IDs Disconnected
**Learning:** The Tailwind floating label pattern in this app's components uses default `for="floating_email"` and `for="floating_password"` values that were copied from documentation but never matched to the actual input `id`s (like `id="email"`, `id="password"`, or `id="username"`). This broke label-clicking focus and screen reader association across all login forms.
**Action:** When implementing or fixing floating labels, always ensure the `for` attribute is updated from the template default to match the specific input's `id`.
