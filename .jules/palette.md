## 2024-05-24 - Fix broken form labels from Tailwind component copy-pasting
**Learning:** The codebase has a pattern of broken form labels resulting from copy-pasting Tailwind component blocks (using placeholder values like `floating_email` instead of actual input IDs). Screen readers cannot associate the label with the input.
**Action:** Always verify that the `for` attribute on `<label>` elements perfectly matches the `id` of the corresponding input when working with forms.
