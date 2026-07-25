## 2024-05-18 - Fix N+1 query in jobpagination.php
**Learning:** Found an N+1 query issue where `jobpagination.php` loops over `job_post` rows and issues a query to `company` for each row inside the loop. This can be resolved with a single `INNER JOIN` query, improving backend performance.
**Action:** Use `INNER JOIN` queries when fetching related records from multiple tables instead of nested SQL queries in `while` loops.
