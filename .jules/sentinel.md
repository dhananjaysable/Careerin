## 2024-04-30 - SQL Injection via unvalidated superglobal
**Vulnerability:** SQL injection and logical bypass in admin/delete-job-post.php via string interpolation of $_GET[id] and improper isset($_GET) check.
**Learning:** Checking isset($_GET) without specifying the key evaluates to true even if the array is empty in some contexts, or bypasses intended checks. Unescaped array access in SQL strings leads directly to SQL injection.
**Prevention:** Always validate specific expected keys (e.g., isset($_GET['id'])) before accessing them. Always use mysqli prepared statements with bind_param instead of string interpolation for SQL queries.
