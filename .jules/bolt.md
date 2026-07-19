## 2024-07-19 - Inner Join for N+1 Queries
**Learning:** Found an N+1 query problem in multiple pages where iterating through `job_post` records results in executing an additional query to fetch `company` details for each job post within the loop.
**Action:** Use an `INNER JOIN` in the initial SQL query to pull the needed information from the `company` table alongside the `job_post` data. Remember to specifically select the needed columns to avoid naming collisions when fetching the results via `fetch_assoc()`.
