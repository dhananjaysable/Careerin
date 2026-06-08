## 2024-06-08 - Unsanitized User Input in SQL Queries
**Vulnerability:** SQL injection vulnerability in `apply.php` where `$_GET['id']` is passed directly into multiple SQL queries and an INSERT statement. The query results can also leak database errors via `$conn->error`.
**Learning:** Legacy PHP code often concatenates request parameters into SQL strings, especially for `$_GET` parameters that are incorrectly assumed to be safe numbers. Also, using `$conn->error` leaks DB internals.
**Prevention:** Always use parameterized queries (e.g., `mysqli` prepare/bind_param) for any user input (`$_GET`, `$_POST`, etc.) entering a database query. Replace direct error echoing with safe error logging.
