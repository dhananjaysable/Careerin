## 2025-02-23 - Optimize row counting in PHP
**Learning:** The codebase frequently uses an inefficient pattern of `SELECT *` followed by `$result->num_rows` to count rows. This causes an O(N) memory and data transfer bottleneck, especially for large tables.
**Action:** Replace `SELECT *` and `$result->num_rows` with `SELECT COUNT(*) AS total` to optimize the query to O(1) memory and time.
