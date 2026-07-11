## 2024-07-11 - SQL Injection in job post view
**Vulnerability:** Direct string interpolation of `$_GET['id']` into SQL query in `view-job-post.php`.
**Learning:** Always use prepared statements for user input, even for read-only `SELECT` queries where the input is an ID.
**Prevention:** Use `$stmt = $conn->prepare()` and `$stmt->bind_param()` instead of `$conn->query()` for all database interactions involving user input.
