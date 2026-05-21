## 2024-05-30 - Fix broken label associations on login pages
**Learning:** The application had broken form label associations due to using placeholder values like `floating_email` instead of actual input IDs. This resulted in labels not properly tying to their respective inputs, breaking accessibility and user experience when clicking the labels.
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms, especially in copied components like Tailwind components.
