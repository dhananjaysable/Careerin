## 2024-05-24 - SQL Injection Fixes
**Vulnerability:** SQL Injection in `apply.php` due to unsanitized input in `$_GET['id']` and `$_SESSION['id_user']`. This pattern is seen across multiple files in the codebase (e.g. search.php).
**Learning:** This codebase frequently uses direct string interpolation for SQL queries without sanitization, leading to SQL injection vulnerabilities. Also error messages frequently echoed the `$sql` string itself leading to information disclosure.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()` or sanitize inputs before constructing SQL queries. Remove raw query strings from error outputs.
