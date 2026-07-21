## 2024-05-24 - SQL Injection in Job Post ID
**Vulnerability:** SQL injection vulnerability in `view-job-post.php` where `$_GET['id']` is directly interpolated into a SQL query string.
**Learning:** Directly concatenating untrusted user input from `$_GET` into SQL strings creates severe SQL injection risks, allowing attackers to manipulate queries.
**Prevention:** For numeric identifiers, explicitly cast the untrusted input to an integer (e.g., `(int) $_GET['id']`) to reliably neutralize SQL injection payloads while keeping the code minimal.
