## 2024-05-24 - SQL Injection in $_GET
**Vulnerability:** SQL Injection in `$_GET[id]` within `apply.php` and DB error leakage
**Learning:** `isset($_GET)` is improperly used instead of `isset($_GET['id'])`. Superglobals are unsafely interpolated into queries. Error messages are directly leaking via `$conn->error`.
**Prevention:** Always validate specific expected keys in superglobals. Always use `mysqli` prepared statements for user input. Never echo `$conn->error` directly to users.
