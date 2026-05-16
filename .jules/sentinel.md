## 2024-05-24 - Fix SQL Injection in apply.php
**Vulnerability:** SQL injection and leaking database errors in `apply.php` due to unsanitized `$_GET` usage without validating specific keys, unparameterized queries, and outputting `$conn->error` directly to the user.
**Learning:** Found a critical pattern where `isset($_GET)` is used without checking for `isset($_GET['id'])`, combined with string interpolation in `$conn->query()` and database errors being leaked.
**Prevention:** Always validate specific superglobal keys (e.g., `isset($_GET['id'])`), use `mysqli` prepared statements with `bind_param` instead of string interpolation, and replace raw database errors with generic user-facing messages.
