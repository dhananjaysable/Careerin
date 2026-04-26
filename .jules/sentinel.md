## 2024-04-26 - [Fix SQL Injection in apply.php]
**Vulnerability:** SQL injection vulnerability in `apply.php` where `$_GET['id']` and `$_SESSION['id_user']` are directly interpolated into SQL queries without escaping or parameterization.
**Learning:** Legacy codebase patterns often use direct string concatenation for SQL queries which can be easily exploited.
**Prevention:** Always use parameterized queries (e.g. `mysqli`'s `prepare()` and `bind_param()`) for all database operations involving user input or session variables derived from user state.
