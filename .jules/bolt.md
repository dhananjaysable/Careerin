## 2024-06-17 - N+1 Queries in Job Listings
**Learning:** The codebase frequently uses nested `while` loops to fetch company details for each job post (N+1 query problem). This is a significant bottleneck.
**Action:** Refactor these nested loops into a single `INNER JOIN` query, preserving the `$row1 = $row;` variable assignment to maintain frontend compatibility.
