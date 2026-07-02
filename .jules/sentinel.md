## 2024-07-02 - SQL Injection in search.php

**Vulnerability:** SQL Injection in `search.php` via unescaped `$_GET` parameters, e.g. `$_GET['search']` and `$_GET['page']` without integer casting or prepared statements.
**Learning:** This codebase frequently uses direct string interpolation for SQL queries without using parameterized queries, leaving multiple injection vectors, especially through `$_GET` variables.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()` and verify proper type binding (e.g. 'i' for integer limits).
