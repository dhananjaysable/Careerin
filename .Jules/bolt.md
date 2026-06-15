## 2024-05-18 - Optimized Dashboard Counters
**Learning:** Found an anti-pattern where the application was using `SELECT *` followed by `$result->num_rows` to count records. This brings all records into memory just to get a count, causing potential memory issues and slowing down the query execution time compared to a simple `SELECT COUNT(*)`. Also found `O(N)` queries fetching company information for each job post in a loop.
**Action:** Replace `SELECT *` queries meant for counting with `SELECT COUNT(*)`. Replace N+1 queries with single `INNER JOIN` queries where appropriate.
