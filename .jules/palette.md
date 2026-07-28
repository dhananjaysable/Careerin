## 2024-07-28 - Fix disconnected floating labels
**Learning:** Tailwind CSS floating labels that use `peer` and `peer-focus` classes often visually appear correct even when the `<label for="...">` attribute does not match the `<input id="...">` attribute. This programmatically detaches the label from the input, causing severe accessibility issues for screen readers.
**Action:** When implementing or modifying floating labels, always explicitly verify that the label's `for` attribute precisely matches the input's `id`.
