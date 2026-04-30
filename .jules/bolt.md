## 2026-04-30 - [Row Counting Anti-Pattern]
**Learning:** Found an inefficient row counting pattern where whole tables are fetched using `SELECT *` just to count the rows using `$result->num_rows`. This leads to O(N) memory overhead and data transfer instead of O(1).
**Action:** Replace `SELECT *` with `SELECT COUNT(*) AS total` when only the number of rows is needed.
