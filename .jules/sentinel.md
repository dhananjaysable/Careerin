## 2024-06-29 - SQL Injection in Job Application Endpoint
**Vulnerability:** The `apply.php` script took raw user input (`$_GET['id']`) and interpolated it directly into multiple SQL queries (`SELECT` and `INSERT`) without any sanitization or type checking, leading to a critical SQL injection vulnerability.
**Learning:** This codebase frequently relies on string interpolation for queries, even when dealing with integers, and fails to handle exceptions gracefully, exposing database internals on errors.
**Prevention:** Always use `mysqli` prepared statements (`$stmt->prepare()` and `$stmt->bind_param()`) for all user input, verify proper type binding (e.g., 'i' for integer limits), and sanitize error messages to prevent data leakage.
