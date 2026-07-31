## 2024-07-31 - Tailwind Floating Labels Break Accessibility
**Learning:** Tailwind floating labels (`peer-focus`) can visually mask broken accessibility. Mismatched `for` attributes on labels visually behave correctly due to CSS, but programmatically detach the label from the input for screen readers.
**Action:** Always verify `for` attributes exactly match `id` attributes when using Tailwind floating label components, rather than relying solely on visual focus testing.
