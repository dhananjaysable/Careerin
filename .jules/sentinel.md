## 2024-07-12 - SQL Injection in view-job-post.php
**Vulnerability:** SQL injection exists in `view-job-post.php` where `$_GET['id']` is directly concatenated into a SQL query string without any sanitization or parameterization.
**Learning:** Raw input variables like `$_GET`, `$_POST`, and `$_COOKIE` are frequently directly interpolated into database queries in this codebase.
**Prevention:** Use `mysqli` prepared statements with `$stmt->bind_param()` or properly cast/sanitize input before using it in SQL queries.
