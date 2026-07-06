## 2024-07-06 - SQL Injection in Admin Delete Job Post
**Vulnerability:** The `admin/delete-job-post.php` script directly interpolated `$_GET['id']` into `DELETE` queries, causing a critical SQL injection vulnerability.
**Learning:** The codebase heavily relies on insecure string concatenation and direct input usage in SQL statements without prior sanitization or validation, often checking `isset($_GET)` instead of checking specific keys like `isset($_GET['id'])`.
**Prevention:** Always use `mysqli` prepared statements (`$stmt = $conn->prepare()`) with `$stmt->bind_param()` for all user-supplied input, and ensure exact keys are verified in global arrays (e.g., `isset($_GET['id'])`).
