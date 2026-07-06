## 2024-05-18 - Icon-only absolute button focus and accessibility
**Learning:** Icon-only absolute buttons need explicit aria-label, hidden SVGs, and moved positioning classes to correctly show focus-visible styles on keyboard navigation.
**Action:** Always move absolute positioning/sizing classes to the button, add focus-visible:ring-2 to the button, add aria-label to the button, and add aria-hidden="true" to the SVG.
