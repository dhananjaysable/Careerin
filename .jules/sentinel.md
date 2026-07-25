## 2024-07-25 - SQL Injection via Uncast Integer
**Vulnerability:** SQL Injection in `$_GET['id']` in `view-job-post.php` and `apply.php` because they're not cast to integers and directly passed to queries.
**Learning:** Legacy PHP code often blindly places unsanitized `$_GET` values directly in SQL strings.
**Prevention:** Always use prepared statements or explicitly cast IDs to integers `(int)` before passing them into SQL strings.
