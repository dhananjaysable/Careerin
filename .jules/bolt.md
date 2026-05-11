## 2024-05-23 - [Optimize row counting anti-pattern]
**Learning:** The codebase has a history of an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`. This leads to O(N) memory usage and data transfer overhead.
**Action:** Always use `SELECT COUNT(*) AS total` and fetch the `total` column to reduce overhead to O(1) when only a count is needed.
