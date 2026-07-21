## 2024-03-24 - N+1 Query Problem in Job Listings
**Learning:** The codebase renders job listings (in `index.php`, `search.php`, and `jobpagination.php`) using nested queries, fetching the `job_post` row first, and then querying the `company` table for each row in a loop (N+1 query). This severely impacts performance when rendering lists of jobs.
**Action:** Replace the nested queries with an `INNER JOIN` in a single query across all job listing scripts. Use explicit column names in the SELECT clause since columns like `createdAt` could cause collisions if fetched with `*`.
