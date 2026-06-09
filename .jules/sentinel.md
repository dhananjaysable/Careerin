## 2024-06-09 - Systemic SQL Injection via User Input
**Vulnerability:** Systemic SQL injection vulnerabilities across multiple files (like `view-job-post.php`, `search.php`, `apply.php`, etc) where user inputs like `$_GET` and `$_POST` are directly concatenated into `mysqli` queries.
**Learning:** The codebase relies heavily on direct string concatenation in queries instead of prepared statements. It also doesn't perform input validation on IDs.
**Prevention:** Always use `mysqli` prepared statements with parameter binding (e.g., `$stmt->bind_param("i", $id)`) instead of string concatenation.
