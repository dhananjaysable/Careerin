## 2024-05-23 - Form Label Accessibility Mismatch
**Learning:** Tailwind CSS `peer` classes can visually link inputs and labels even when their programmatic `id` and `for` attributes are mismatched. This visually working state hides an accessibility flaw where screen readers fail to associate the label with the input.
**Action:** When reviewing or updating form fields that use Tailwind floating label patterns, always explicitly verify that the `label for` attribute exactly matches the corresponding `input id` attribute.
