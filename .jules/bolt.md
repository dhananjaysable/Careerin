## 2024-05-24 - N+1 Queries in Feed Generation
**Learning:** Found an N+1 query issue in `jobpagination.php` and `index.php` where a separate query is made to fetch company details for each job post in a loop.
**Action:** Replace looped queries with a single SQL `JOIN` between `job_post` and `company` to dramatically reduce database calls.
