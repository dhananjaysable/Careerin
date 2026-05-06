## 2026-05-06 - [Label ID Matching]
**Learning:** Broken label associations from copy-pasting Tailwind component blocks (e.g. using placeholder values like `floating_email`) are a recurring pattern across multiple login forms in this application.
**Action:** When working with forms or copying Tailwind blocks, ensure the `for` attribute on the `<label>` element perfectly matches the `id` of the corresponding `<input>` to maintain accessibility for screen readers and clickable labels.
