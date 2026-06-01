## 2024-06-01 - SQL Injection in Database Queries
**Vulnerability:** SQL Injection via unsanitized $_GET and $_POST variables concatenated directly into SQL queries.
**Learning:** The codebase frequently uses raw string concatenation for user inputs in database queries, which allows malicious users to execute arbitrary SQL commands. Additionally, `isset($_GET)` is used to check for input without verifying specific keys.
**Prevention:** Always use `mysqli` prepared statements with `bind_param` instead of string concatenation, and check for specific keys like `isset($_GET['id'])` rather than the whole `$_GET` array.
