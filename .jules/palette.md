## 2024-07-05 - Fix focus states on absolutely positioned icon buttons
**Learning:** Icon-only `<button>` elements positioned absolutely frequently have their sizing and positioning classes on the inner `<svg>`. This causes the keyboard focus ring (e.g. `focus-visible:ring-2`) to have a 0x0 size and not wrap the icon properly if applied to the parent `<button>`.
**Action:** Move positioning and sizing classes from the `<svg>` to the parent `<button>` and add `aria-label` to the button and `aria-hidden="true"` to the inner `<svg>`.
