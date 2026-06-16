## 2024-05-24 - N+1 Query Anti-Pattern
**Learning:** The codebase frequently uses `while` loops with nested SQL queries (the N+1 problem) to fetch relational data, such as job posts and their associated company details.
**Action:** Replace these nested loops with `INNER JOIN` queries to significantly reduce database hits and improve overall application performance.
