## 2024-05-23 - [O(N) memory anti-pattern for counting rows]
**Learning:** The codebase has historically suffered from an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`.
**Action:** Ensure to use `SELECT COUNT(*) AS total` to reduce O(N) memory usage and data transfer to O(1).
