## 2024-05-26 - Information Leakage and SQL Injection in `apply.php`
**Vulnerability:** SQL injection exists due to direct interpolation of `$_GET['id']` into SQL queries. Additionally, a database error message leaks the exact SQL query structure. The script also evaluated `if(isset($_GET))` directly, which evaluates to true even if the array is empty.
**Learning:** Always use prepared statements when handling user input. Ensure error messages exposed to users are generic and do not reveal sensitive internal query structures. Check specific required keys like `isset($_GET['id'])`.
**Prevention:** Use `mysqli` parameterized queries (`bind_param`), evaluate specific array keys, and fail securely without logging raw queries to the user interface.
