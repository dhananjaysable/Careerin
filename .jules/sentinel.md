## 2024-05-24 - SQL Injection and Information Leakage in apply.php
**Vulnerability:** SQL injection via unsanitized `$_GET['id']` parameter directly interpolated into SQL queries. Information leakage via echoing `$conn->error` back to the user upon database query failure.
**Learning:** Legacy PHP code often interpolates variables directly and uses `isset($_GET)` improperly (instead of checking specific keys), combined with verbose error handling that leaks database structure.
**Prevention:** Always use `isset($_GET['key'])` to validate input presence. Always use `mysqli` prepared statements with `bind_param` instead of string interpolation. Never echo raw database errors (`$conn->error`) to the user; replace with generic error messages.
