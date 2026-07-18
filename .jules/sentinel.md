## 2024-07-18 - Fix SQL injection in company reject endpoint
**Vulnerability:** SQL injection via unescaped `$_GET['id']` and `$_GET['id_jobpost']` parameters in `company/reject.php`.
**Learning:** Legacy PHP files in this repo directly interpolate `$_GET` numeric parameters into SQL queries.
**Prevention:** For numeric identifiers, enforce `(int)` typecasting on `$_GET` or `$_POST` variables before passing them into query strings to prevent SQL injection without requiring a full refactor to prepared statements.
