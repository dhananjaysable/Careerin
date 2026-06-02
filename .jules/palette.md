## 2024-06-02 - Form Label Associations
**Learning:** The application's login pages contained broken form label associations (`for` attributes pointing to non-existent IDs like `floating_email`) due to copying and pasting Tailwind UI components without updating them.
**Action:** Always verify that `for` attributes exactly match the `id` of the target input elements when encountering raw HTML or UI framework snippets, as they dictate screen reader behavior and click-to-focus functionality.
