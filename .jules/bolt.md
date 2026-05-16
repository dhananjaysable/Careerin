## 2024-05-16 - [O(N) memory usage for row counting]
**Learning:** The codebase has historically suffered from an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`.
**Action:** Use `SELECT COUNT(*) AS total` to reduce O(N) memory usage and data transfer to O(1).
