## 2026-04-27 - [Optimize Row Counting Anti-Pattern]
**Learning:** The codebase contains an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`. This should be optimized by replacing it with `SELECT COUNT(*) AS total` to reduce O(N) memory usage and data transfer to O(1).
**Action:** Optimize row counting across the dashboard/index files by refactoring `SELECT *` queries to `SELECT COUNT(*) AS total` and retrieving the `total` value.
