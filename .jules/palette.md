## 2026-04-27 - Fix form label associations
**Learning:** Tailwind floating labels often use generic `floating_*` placeholder IDs in `for` attributes that fail to associate with the actual input `id`, breaking screen reader compatibility and click-to-focus behavior.
**Action:** Always verify that `for` attributes perfectly match the input's `id`, particularly when using copy-pasted Tailwind component blocks.
