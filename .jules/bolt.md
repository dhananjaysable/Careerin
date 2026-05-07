## 2024-05-24 - N+1 query patterns in PHP
**Learning:** Found widespread N+1 query patterns in job fetch loops (e.g., jobpagination.php, index.php) where a query inside a while loop fetches related company data for each job.
**Action:** Convert to SQL INNER JOINs to eliminate the bottleneck.

## 2024-05-24 - Row counting anti-pattern
**Learning:** Found inefficient row counting via `SELECT *` and `$result->num_rows` across the application (index.php, admin/dashboard.php), loading huge amounts of unneeded data into memory.
**Action:** Replace with `SELECT COUNT(*) AS total` to reduce memory usage and data transfer to O(1).
