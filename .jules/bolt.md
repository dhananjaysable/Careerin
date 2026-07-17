## 2024-05-24 - N+1 Query Anti-Pattern in List Views
**Learning:** The codebase relies heavily on nested `SELECT` loops to fetch related company data for job posts (e.g., in `jobpagination.php`, `search.php`, and `index.php`), resulting in O(N+1) database queries per page load.
**Action:** Always refactor nested database queries into single `INNER JOIN` statements when fetching relational data, ensuring explicit column selection (e.g., `company.logo`, `company.companyname`) to avoid data collisions with `job_post` columns.
