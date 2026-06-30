## 2025-02-18 - Fix SQL injection in apply.php
**Vulnerability:** SQL injection vulnerability found in `apply.php`, where `$_GET['id']` is directly embedded into `SELECT` and `INSERT` queries without sanitization or prepared statements.
**Learning:** This codebase frequently uses direct string interpolation for SQL queries which allows payloads like `1' OR 1=1 --` to bypass logical checks.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()` and explicit type casting (e.g., 'i' for integers) for any database operation involving user input.
