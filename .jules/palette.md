## 2024-07-20 - Fix mismatched floating labels
**Learning:** The repository uses Tailwind CSS floating labels (`peer` and `peer-focus` classes). The `for` attribute on the labels was incorrect (`floating_email` instead of `email`), but it visually appeared correct due to CSS. This programmatically detaches the label, breaking accessibility and screen reader support.
**Action:** When working with Tailwind floating labels, always ensure the `<label for="...">` attribute exactly matches the `<input id="...">` attribute.
