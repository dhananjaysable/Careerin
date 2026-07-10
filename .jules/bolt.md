## 2024-05-24 - N+1 Query Problem in Jobs List
**Learning:** Found N+1 query patterns when loading job lists with company details. The system runs nested `while` loops executing separate `SELECT * FROM company WHERE id_company = X` queries for each job post instead of using an `INNER JOIN`.
**Action:** Refactor `jobpagination.php` and `index.php` to use `INNER JOIN` in queries that display jobs alongside their respective company information. This will reduce database hits per page load and improve scalability.
