## 2024-05-18 - N+1 query anti-pattern in job listing
**Learning:** The codebase frequently exhibits the N+1 query performance anti-pattern, using nested `while` loops and separate SQL queries to fetch relational data (like job posts and company details).
**Action:** Fix these bottlenecks by refactoring the separate queries into a single `INNER JOIN` query, preserving existing variable assignments (e.g., `$row1 = $row;`) to maintain frontend HTML compatibility.
