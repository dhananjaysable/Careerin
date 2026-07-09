## 2024-05-24 - Fix mismatched label attributes in login forms
**Learning:** Tailwind floating label components often contain placeholder `for` attributes (like `floating_email`) that become disconnected from the actual input `id`s (like `username` or `email`) during implementation, breaking screen reader accessibility.
**Action:** Always verify that label `for` attributes exactly match the associated input `id` when using floating label patterns or copying component templates.
