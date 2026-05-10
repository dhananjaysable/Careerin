## 2024-05-15 - [SQL Injection via Missing ID Validation in GET Array]
**Vulnerability:** SQL Injection in `apply.php` where `$_GET['id']` was interpolated directly into SQL queries, exacerbated by checking `if(isset($_GET))` instead of checking the specific key.
**Learning:** `isset($_GET)` always returns true if any GET parameter is passed, and interpolating variables directly into queries is a critical SQL injection pattern in this codebase.
**Prevention:** Always check specific expected array keys (e.g. `isset($_GET['id'])`) and always use `mysqli` prepared statements with parameter binding for database operations instead of string interpolation.
