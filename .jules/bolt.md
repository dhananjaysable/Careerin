## 2024-06-30 - Fix N+1 query pattern in PHP listing endpoints
**Learning:** The PHP codebase frequently exhibits the N+1 query performance anti-pattern by using nested `while` loops and separate SQL queries to fetch relational data (like job posts and company details).
**Action:** Fix these bottlenecks by refactoring the separate queries into a single `INNER JOIN` query. When doing this, preserve existing variable assignments (e.g., `$row1 = $row;`) to maintain frontend HTML compatibility and explicitly select specific columns to avoid data collisions in `fetch_assoc()`.
