## 2024-03-22 - SQL Injection in $_GET params
**Vulnerability:** SQL injection via unsanitized `$_GET` variables used directly in queries (e.g., `$_GET[id]`).
**Learning:** The codebase incorrectly assumed `isset($_GET)` implies keys exist, and used direct string interpolation for database queries instead of parameterized queries.
**Prevention:** Always use `isset($_GET[key])` to check for specific parameters and use `mysqli` prepared statements with `bind_param` instead of string interpolation for all user inputs.
