## 2024-05-01 - [Avoid O(N) memory allocation for row counts]
**Learning:** The codebase has an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`. This can consume significant O(N) memory and degrade performance as the database grows.
**Action:** Ensure to use `SELECT COUNT(*) AS total` to reduce memory usage and data transfer to O(1) when fetching counts for stats.
