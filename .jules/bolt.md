## 2026-07-04 - Fix N+1 Query in Job Pagination
**Learning:** The codebase frequently exhibits an N+1 query performance anti-pattern by using nested `while` loops with separate SQL queries to fetch relational data (like job posts and company details).
**Action:** Replace nested loops with a single `INNER JOIN` query, explicitly selecting columns (e.g., `company.companyname`) to avoid data collisions, and use existing variable assignments like `$row1 = $row;` to maintain frontend compatibility.
