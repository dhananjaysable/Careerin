## 2024-06-29 - SQL Injection in view-job-post.php
**Vulnerability:** Found direct string interpolation of `$_GET['id']` in the `SELECT` query in `view-job-post.php`, making it vulnerable to SQL injection.
**Learning:** This pattern of directly embedding user input from `$_GET` into SQL queries without sanitization or parameterization is a common risk in this codebase.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()` and explicitly cast inputs, like `$_GET['id']` to `(int)` when expecting integer values.
