## 2026-04-21 - N+1 Query Anti-Pattern
**Learning:** Found a recurring N+1 query problem where job posts are selected and then a separate query is executed inside a loop to fetch the corresponding company details.
**Action:** Replaced these occurrences with a single `INNER JOIN` query to fetch all required data at once, significantly improving database query performance.
