## 2024-05-29 - [CRITICAL] Fix SQL Injection in Search
**Vulnerability:** SQL Injection in `search.php` due to unsanitized `$_GET['search']` parameter in multiple `SELECT` queries.
**Learning:** Using raw user input in SQL queries can lead to SQL injection. In this codebase, string interpolation was used for `LIKE`, `=`, and `>=` comparisons.
**Prevention:** Always use parameterized queries (e.g., `mysqli::prepare` and `bind_param`) for user-supplied data, and type cast integer values like `LIMIT` and `OFFSET`.
