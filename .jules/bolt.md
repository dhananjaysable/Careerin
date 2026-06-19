## 2024-05-15 - [Refactor N+1 Query to INNER JOIN]
**Learning:** Found an N+1 query problem in the "Latest Jobs" section on the main page. The code iterates through job posts and makes a separate query to fetch company details for each post. This could be optimized using an INNER JOIN.
**Action:** Always check nested loops for N+1 queries. Refactor N+1 queries by merging the queries with an `INNER JOIN`.
