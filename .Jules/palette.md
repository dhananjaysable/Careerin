## 2024-05-08 - [Broken form label associations due to copy-pasting]
**Learning:** Tailwind floating label snippets frequently contain disconnected `for` attributes (like `floating_email`) which break screen reader mapping when they do not match the input ID.
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms, as previous assumptions about some files already being fixed were incorrect.
