## 2024-05-24 - Broken Form Label Associations
**Learning:** Copy-pasting Tailwind component blocks can lead to broken form label associations (e.g., `for="floating_email"` instead of the actual input ID).
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms.
