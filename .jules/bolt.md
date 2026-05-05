## 2024-05-05 - [N+1 query pattern in backend]
**Learning:** Found N+1 query patterns implemented via nested `while` loops with separate queries to fetch relational data in PHP files (e.g. `search.php`, `index.php`, `jobpagination.php`).
**Action:** Replace these N+1 query patterns with single `SELECT` statements using `INNER JOIN` between the tables (e.g. `job_post` and `company`) to significantly reduce database round-trips and memory overhead.
