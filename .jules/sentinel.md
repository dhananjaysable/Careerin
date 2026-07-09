## 2024-05-15 - Unsanitized GET parameters in search.php

**Vulnerability:** The application utilizes unsanitized `$_GET['search']` input directly in database queries within `search.php`. For example, `SELECT * FROM company WHERE city='$_GET[search]'` and `SELECT * FROM job_post WHERE experience>='$_GET[search]'`. This exposes the application to SQL injection attacks, where a malicious user could craft a URL containing SQL commands in the `search` parameter, potentially reading, modifying, or deleting database content.

**Learning:** Developers must never trust user input. Directly embedding `$_GET`, `$_POST`, or `$_REQUEST` variables into SQL queries is a critical security flaw. The codebase must consistently employ prepared statements (e.g., using `$conn->prepare()`, `$stmt->bind_param()`, and `$stmt->execute()`) for all database interactions involving user-supplied data to prevent SQL injection.

**Prevention:** Always use parameterized queries or prepared statements when constructing SQL queries with dynamic data. Never concatenate or interpolate user input directly into SQL strings. Implement input validation and sanitization as a defense-in-depth measure.
