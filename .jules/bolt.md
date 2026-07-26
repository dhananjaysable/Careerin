
## 2024-07-26 - N+1 Query in Latest Jobs (index.php)
**Learning:** Found a classic N+1 query pattern where a loop iterating over random job posts executed a separate SELECT query to fetch the associated company details for each post.
**Action:** Replaced the nested loop and separate queries with a single, efficient INNER JOIN query selecting exactly the required columns from both `job_post` and `company` tables.
