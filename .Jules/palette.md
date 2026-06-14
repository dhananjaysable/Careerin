## 2024-05-14 - Icon-only absolute buttons
**Learning:** Absolute positioned icon-only `<button>` elements within input wrappers in this app often lack `aria-label`, `aria-hidden` on inner SVGs, and visual focus states because styling is applied to the SVG instead of the button itself.
**Action:** When adding accessibility to these buttons, always move positioning/sizing classes (like `w-8 h-10 absolute`) from the `<svg>` to the `<button>`, and add Tailwind focus classes (e.g., `focus-visible:ring-2`) to ensure keyboard users can see where they are. Add `aria-hidden="true"` to the SVG.
