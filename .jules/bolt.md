## 2024-05-24 - Fix N+1 Query in Job Pagination
**Learning:** This codebase frequently uses the N+1 query anti-pattern, executing nested `while` loops with separate SQL queries to fetch relational data (e.g. joining job posts and companies). Wildcard selects (`SELECT *`) across joined tables cause column collisions because tables share column names (e.g., `createdAt`).
**Action:** Always refactor nested loops into a single `INNER JOIN`, explicitly select specific required columns, and preserve existing variable assignments (e.g., `$row1 = $row;`) to maintain frontend HTML compatibility.
