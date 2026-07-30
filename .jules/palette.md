## 2024-05-24 - Tailwind Floating Labels Detachment
**Learning:** Tailwind CSS floating labels using `peer` and `peer-focus` classes can make forms visually appear correct even when the `<label for="...">` attribute is completely mismatched with the `<input id="...">`. This creates a hidden accessibility trap where screen readers cannot associate the label with the input, despite it looking fine.
**Action:** Always programmatically verify that `for` attributes exactly match input `id`s when using Tailwind `peer` classes, rather than relying on visual testing.
