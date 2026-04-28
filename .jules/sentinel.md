## 2026-04-28 - Parameterized queries for LIKE operators
**Vulnerability:** SQL injection when using string interpolation with `LIKE '%%'`.
**Learning:** Using prepared statements with `LIKE` requires concatenating the wildcards (`%`) to the variable in PHP before binding, rather than including them in the SQL query string directly (e.g., `$search = "%" . $_GET['search'] . "%"; $stmt->bind_param("s", $search);`).
**Prevention:** Always use parameterized queries for all user input, and handle wildcard formatting prior to binding parameters.
