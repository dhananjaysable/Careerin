## 2024-06-18 - N+1 Query Problem

**Learning:** This codebase heavily relies on N+1 query patterns when rendering lists of job posts. The initial query fetches jobs, and then inside the `while` loop, another query is executed to fetch the corresponding company details. This leads to a massive performance bottleneck, particularly as the dataset grows. Additionally, pagination is applied but the database operations are poorly structured.

**Action:** Refactor `jobpagination.php` (and potentially other files like `search.php` and `index.php`) to use `INNER JOIN` in the initial SQL query, fetching both job and company details simultaneously. This reduces N+1 queries to a single efficient query.
