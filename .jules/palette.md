## 2026-06-20 - Fix Search Button Focus Ring

**Learning:** Absolute positioning on child icons prevents proper `focus-visible` styling on parent buttons. The focus ring appears incorrectly around an empty container rather than the icon.
**Action:** Move absolute positioning and dimensions classes to the `<button>` element, and use `w-full h-full` on the inner `<svg>`. Add `aria-hidden="true"` to the SVG and an `aria-label` to the button.
