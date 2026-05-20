## 2024-05-13 - [Broken Form Labels]
**Learning:** The login pages have mismatched `for` attributes on labels caused by copy-pasting Tailwind components (e.g., `for="floating_email"` paired with `id="email"` or `id="username"`). This prevents clicking the label from focusing the input, breaking accessibility and interaction.
**Action:** Always verify that the `for` attribute precisely matches the `id` of the target input element. Ensure to fix `login-candidates.php`, `login-company.php`, and `admin/index.php`.
