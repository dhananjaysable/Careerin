## 2024-07-08 - Added ARIA label and focus ring to icon-only search button
**Learning:** Absolutely positioned SVGs inside unstyled buttons prevent proper focus ring sizing and positioning.
**Action:** Move positioning and sizing classes to the parent button and use `focus-visible:ring-2` to ensure keyboard focus rings correctly wrap the interactive element.
