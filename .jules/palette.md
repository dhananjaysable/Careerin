## 2024-05-18 - Icon-Only Button Accessibility Pattern
**Learning:** Found an icon-only search button in `jobs.php` which only contains an SVG and lacks any `aria-label`, making it completely invisible/unusable to screen reader users. I also observed similar button structures using `lord-icon` without `aria-label`.
**Action:** Always add `aria-label` to buttons containing only icons (like SVGs or `lord-icons`) across the codebase. Today I will fix the search button in `jobs.php` to include an `aria-label="Search jobs"`.
