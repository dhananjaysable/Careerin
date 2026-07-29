## 2024-05-18 - Optimized N+1 Query in Job Pagination
**Learning:** Nested loops querying database records within loops inherently create an N+1 query problem, increasing latency with every DB fetch.
**Action:** Replace nested query patterns with optimized `INNER JOIN` operations to minimize database connections and execute a single consolidated fetch in O(1) ops.
