## 2024-05-24 - Fix broken form label associations
**Learning:** Tailwind component blocks with placeholder label "for" attributes (e.g., `floating_email`) were copy-pasted without updating them to match the actual input IDs, breaking accessibility and click-to-focus behavior.
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when using or reviewing form templates.
