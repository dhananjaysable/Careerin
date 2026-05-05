## 2024-05-24 - Fix broken form label associations
**Learning:** Tailwind CSS component copy-pasting often leads to broken form label associations where the `for` attribute (e.g., `floating_email`) does not match the actual `id` of the input field. This completely breaks accessibility for screen readers on crucial forms like logins.
**Action:** Always verify `for` attributes exactly match their corresponding input `id` attributes when working with forms, especially in codebases that use Tailwind UI components.
