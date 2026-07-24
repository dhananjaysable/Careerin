## 2024-05-24 - SQL Injection in Job Post View
**Vulnerability:** SQL injection in `view-job-post.php` via unsanitized `$_GET['id']` in query string.
**Learning:** Raw `$_GET` variables were directly interpolated into SQL queries, bypassing sanitization.
**Prevention:** Always cast numeric identifiers from user input to integer using `(int)` or use prepared statements before database queries.
