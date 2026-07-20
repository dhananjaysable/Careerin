## 2025-02-14 - Fix SQL Injection in view-job-post.php
**Vulnerability:** A critical SQL injection vulnerability was found in `view-job-post.php` where `$_GET['id']` was directly interpolated into a database query string without any sanitization or parameterization.
**Learning:** In legacy PHP codebases using `mysqli` where retrofitting prepared statements across the entire application may be structurally risky or exceed scope, typecasting untrusted numeric input (e.g., `(int) $_GET['id']`) is a highly effective, low-risk mitigation strategy.
**Prevention:** Always validate and typecast untrusted user input originating from `$_GET` or `$_POST` before using it in database queries. For numeric IDs, a simple `(int)` cast is sufficient.
