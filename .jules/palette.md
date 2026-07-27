## 2024-07-27 - Mismatched Floating Labels in Forms
**Learning:** Tailwind CSS floating labels using `peer` and `peer-focus` classes can visually appear perfectly functional even when the `<label for="...">` attribute is completely detached from the `<input id="...">` attribute. This breaks accessibility for screen reader users who rely on programmatic association.
**Action:** Always verify that `<label for="...">` values exactly match their associated `<input id="...">` attributes when implementing or modifying floating label patterns, regardless of whether they appear visually correct.
