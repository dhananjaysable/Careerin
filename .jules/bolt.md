## 2024-07-18 - Avoid N+1 Queries with INNER JOIN in PHP Loops
**Learning:** Found an N+1 query problem in multiple places (index.php, jobpagination.php, search.php) where a query to `job_post` is followed by an inner query to `company` for each row inside a `while` loop. This severely impacts database performance, especially when there are many rows.
**Action:** Replace nested loops and queries with a single `INNER JOIN` SQL statement to fetch all required data in one go, selecting explicit columns from the joined tables to avoid name collisions.
