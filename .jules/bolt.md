## 2026-05-29 - Fixed N+1 Query in Job Listings
**Learning:** The application was suffering from severe N+1 query problems in job listing endpoints (`jobpagination.php`, `index.php`, `search.php`), executing an additional query for each job post to fetch company details.
**Action:** Always use `INNER JOIN` in queries that fetch related entity details (like company information for a job post) instead of fetching them in a nested loop in PHP.
