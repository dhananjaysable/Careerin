## 2024-06-25 - Fix SQL Injection in Job Post View
**Vulnerability:** Unsanitized direct injection of `$_GET['id']` into SQL query in `view-job-post.php`.
**Learning:** The codebase frequently uses direct string interpolation for SQL queries without input validation or prepared statements, exposing the database to SQL injection attacks.
**Prevention:** Always use parameterized queries (`$stmt->bind_param()`) when passing user input to the database instead of string concatenation or interpolation.
