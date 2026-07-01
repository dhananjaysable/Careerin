## 2026-07-01 - SQL Injection in Job Application Endpoint
**Vulnerability:** Found direct string interpolation of `$_GET['id']` into SQL queries in `apply.php`, leading to critical SQL injection.
**Learning:** In a PHP/MySQLi architecture, even seemingly innocuous endpoints meant for simply handling a click (like `apply.php?id=1`) are prime targets if parameters are directly concatenated into queries.
**Prevention:** Always use parameterized queries (e.g., `$stmt->bind_param`) for all user-supplied input, regardless of how the endpoint is invoked.
