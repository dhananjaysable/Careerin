## 2024-06-04 - Broken form labels on copy-pasted Tailwind components
**Learning:** The copy-pasted Tailwind input components frequently retain placeholder `for` attributes (e.g., `for="floating_email"`) instead of matching the exact `id` of the input element, breaking screen reader association and click-to-focus functionality.
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms, as assumptions about files being fixed were incorrect.
