1. **Identify the UX/Accessibility issue**:
   - The application has an icon-only button used for searching jobs in `jobs.php` (line 262) that lacks an `aria-label`. This violates the `add aria-labels to icon-only buttons` guideline from the prompt.
   - The issue has been found by inspecting the search button inside `jobs.php` which only has an SVG inside it and no text content.

2. **Apply the fix in `jobs.php`**:
   - Add `aria-label="Search jobs"` to the `<button id="searchBtn" ...>` in `jobs.php`.
   - Ensure the modified code remains under 50 lines and uses the existing design and classes.

3. **Verify the change via PHP syntax check**:
   - Run `php -l jobs.php` to ensure no syntax errors were introduced.

4. **Verify the change via Playwright test**:
   - Write a python script using Playwright to visit the `jobs.php` page, wait for the search button, check if it has the `aria-label` attribute using `.get_attribute()`, and take a full-page screenshot.

5. **Complete pre-commit steps to ensure proper testing, verification, review, and reflection are done**:
   - Run `pre_commit_instructions` tool and adhere to it.
   - Wait for feedback from standard PR pipeline rules.

6. **Create PR/Submit the change**:
   - Follow the PR title format "🎨 Palette: [UX improvement]".
   - Include 'What', 'Why', 'Before/After' and 'Accessibility' descriptions.
