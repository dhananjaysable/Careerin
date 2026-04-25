## 2024-05-24 - [Optimize N+1 query]
**Learning:** Found an N+1 query pattern in `index.php`, `jobpagination.php`, and `search.php`. The pages were querying the `job_post` table and then running a separate query for each row to fetch data from the `company` table.
**Action:** Used `JOIN` queries to consolidate these into single requests to reduce database roundtrips and improve page performance.
