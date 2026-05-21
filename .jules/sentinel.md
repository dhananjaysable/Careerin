## 2024-11-20 - Fix SQL Injection in apply endpoint
**Vulnerability:** SQL Injection via unescaped `$_GET['id']` in `apply.php`.
**Learning:** Found critical SQL injection pattern where `$_GET` variables are directly embedded in queries, and checking `isset($_GET)` incorrectly assumes specific keys exist.
**Prevention:** Always use parameterized queries with `mysqli` prepared statements (`$conn->prepare`) and specifically validate required `$_GET` keys (e.g., `isset($_GET['id'])`).
