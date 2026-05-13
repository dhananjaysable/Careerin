## 2026-05-13 - [Fix SQL Injection in apply.php]
**Vulnerability:** Critical SQL Injection and Database Structure Leakage
**Learning:** `apply.php` was directly interpolating `$_GET['id']` and `$_SESSION['id_user']` into raw SQL queries. Additionally, failed database inserts leaked structure info by echoing `$conn->error`.
**Prevention:** Always use `mysqli` prepared statements with parameter binding for database interactions. Replace direct DB error echoes with generic user-facing messages, logging the actual error.
