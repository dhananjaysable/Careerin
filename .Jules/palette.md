## 2024-05-04 - Broken Form Label Associations
**Learning:** Tailwind floating label components were copy-pasted with default `for="floating_email"` and `for="floating_password"` attributes, which do not match the actual input IDs (`email`, `password`, `username`). This breaks screen reader support and click-to-focus functionality.
**Action:** Always verify that the `for` attribute on `<label>` elements matches the `id` of the corresponding input perfectly, especially when using pre-built UI components.
