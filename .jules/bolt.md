## 2026-05-18 - [N+1 Queries and Inefficient Row Counting]
**Learning:** This codebase relies heavily on the `SELECT *` + `num_rows` anti-pattern for aggregations, causing O(N) memory allocation instead of O(1). Additionally, it uses N+1 queries (looping nested SELECT queries) instead of INNER JOINs.
**Action:** Replace `SELECT *` row counting with `SELECT COUNT(*) AS total` and replace N+1 nested loops with `INNER JOIN` to improve database query execution times and reduce memory overhead.
