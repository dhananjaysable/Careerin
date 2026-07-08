## 2024-05-23 - Fix N+1 Query in Job Pagination
**Learning:** The codebase frequently exhibits the N+1 query performance anti-pattern, using nested while loops and separate SQL queries to fetch relational data (like job posts and company details).
**Action:** Fix these bottlenecks by refactoring the separate queries into a single INNER JOIN query, explicitly selecting necessary columns to prevent data collisions, and preserving existing variable assignments (e.g., $row1 = $row;) to maintain frontend HTML compatibility.
