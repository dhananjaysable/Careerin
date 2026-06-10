## 2024-05-24 - Fix floating label associations
**Learning:** The floating labels in the login forms used incorrect `for` attributes (`floating_email` instead of `email`), breaking the programmatic association with the inputs and rendering them inaccessible to screen readers and mouse clicks.
**Action:** Ensure `for` attributes perfectly match the corresponding input `id` when implementing floating label patterns with Tailwind CSS to ensure accessibility and proper focus management.
