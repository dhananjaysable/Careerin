## 2024-07-14 - Mismatched Form Labels

**Learning:** Tailwind floating label components in this app frequently contain mismatched `for` attributes (e.g. `for="floating_email"` paired with `id="email"`). This breaks screen reader associations and click-to-focus functionality.

**Action:** Systematically check and fix all `<label for="...">` attributes across the application to ensure they match their respective `<input id="...">` exactly.
