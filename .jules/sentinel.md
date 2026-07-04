## 2024-07-04 - Fix SQL Injection in search.php
**Vulnerability:** Direct string interpolation of user input (`$_GET['search']`) into SQL queries without validation or parameterization, leading to SQL injection.
**Learning:** Search queries need proper parameterized queries with `mysqli_stmt` to prevent SQL injection, especially on public endpoints.
**Prevention:** Use prepared statements `->prepare()` and `->bind_param()` for all user-supplied data in queries.
