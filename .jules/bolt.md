## 2024-05-24 - [Row counting anti-pattern]
**Learning:** The application uses a pattern of fetching entire tables using `SELECT *` followed by checking `$result->num_rows` for statistics, causing memory issues.
**Action:** Always replace this pattern with `SELECT COUNT(*) AS total` to reduce O(N) memory usage and data transfer to O(1).
