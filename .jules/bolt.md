## 2024-07-23 - [Initialization]
**Learning:** Initiated bolt.md to track critical performance insights.
**Action:** Use this to record codebase-specific performance patterns or anti-patterns, unexpected optimization results, and lessons learned.
## 2024-07-23 - [N+1 Query Issue in `jobpagination.php`]
**Learning:** Found a classic N+1 query issue in `jobpagination.php` where it fetches paginated job posts, and for each job post, it runs another query to fetch the company details. This is extremely inefficient since it performs 1 + N queries (where N is the limit).
**Action:** Replace the N+1 queries with a single `INNER JOIN` query. Specifically, when selecting from `job_post` and joining with `company`, explicitly select only the required columns (`job_post.*`, `company.companyname`, `company.city`, `company.logo`) to avoid data collisions in `fetch_assoc()`.
