## 2026-05-19 - [Missing ARIA labels on Icon-only Buttons]
**Learning:** The application extensively uses SVG and lord-icons for icon-only buttons (like the job search button) without providing aria-label attributes, making these interactive elements invisible or uninformative to screen reader users.
**Action:** Always verify that buttons containing only visual elements (SVGs, lord-icons) have descriptive aria-label attributes applied directly to the button element.
