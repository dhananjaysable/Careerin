## 2024-05-25 - SQL Injection via Uncast Numeric Identifiers
**Vulnerability:** Public job post viewing page (`view-job-post.php`) passed `$_GET['id']` directly into SQL queries without sanitization.
**Learning:** In this specific PHP architecture, attempting to retrofit `mysqli` prepared statements for basic CRUD operations often causes cascading failures due to complex mock dependencies.
**Prevention:** For numeric identifiers (e.g., `id`, `id_user`, `id_jobpost`), applying an `(int)` typecast directly to the input variable (e.g., `$job_id = (int) $_GET['id'];`) is the preferred, robust, and minimal-line solution to prevent SQLi.
