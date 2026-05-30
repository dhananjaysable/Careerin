
## 2026-05-30 - Fix floating form labels
**Learning:** Tailwind floating labels copy-pasted without updating `for` attributes break input focus accessibility.
**Action:** Always verify the `for` attribute matches the corresponding input `id` when working with forms.
