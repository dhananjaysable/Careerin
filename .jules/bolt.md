## 2026-05-15 - [O(N) Row Counting Anti-pattern]
**Learning:** The codebase repeatedly uses `SELECT *` with `$result->num_rows` just to count rows, which causes severe O(N) memory/data transfer issues on large tables.
**Action:** Always replace this pattern with `SELECT COUNT(*) AS total` and fetch the alias to ensure O(1) memory usage.
