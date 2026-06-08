## 2024-06-08 - Fixed floating labels
**Learning:** The codebase has a pattern of broken form labels resulting from copy-pasting Tailwind component blocks. The `for` attribute on `<label>` elements must perfectly match the `id` of the corresponding input.
**Action:** Always verify that the `for` attribute on `<label>` elements matches the `id` of the input when working with forms.
