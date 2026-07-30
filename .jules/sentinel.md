## 2024-05-18 - Unauthenticated SQL Injection in view-job-post.php
**Vulnerability:** Pervasive use of unsanitized user input (e.g., `$_GET['id']`) directly interpolated into SQL queries, leading to critical SQL injection vulnerabilities.
**Learning:** The codebase heavily relies on `mysqli` without prepared statements, making it highly susceptible to SQL injection. Refactoring to prepared statements across the board is risky and invasive, but for numeric identifiers, simple type casting is effective and minimal.
**Prevention:** For numeric identifiers (like `id`), cast the untrusted input to an integer (e.g., `$job_id = (int) $_GET['id'];`) before interpolating it into queries.
