## YYYY-MM-DD - [Title]
**Learning:** [Insight]
**Action:** [How to apply next time]
## 2024-05-25 - Efficient Row Counting
**Learning:** This codebase historically used an extremely inefficient pattern for counting database rows: fetching entire tables with `SELECT *` into memory and checking `$result->num_rows`. As tables grow, this O(N) memory allocation and network transfer becomes a severe bottleneck.
**Action:** When counting rows or verifying existence, always refactor `SELECT *` + `num_rows` to use `SELECT COUNT(*) AS total` for O(1) performance.
