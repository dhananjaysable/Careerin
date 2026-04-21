## 2024-04-21 - Pervasive SQL Injection via GET parameters
**Vulnerability:** Extensive SQL injection vulnerabilities exist throughout the application because user inputs from `$_GET` and `$_POST` are directly concatenated into SQL queries (e.g., `SELECT * FROM job_post WHERE jobtitle LIKE '%$_GET[search]%'`).
**Learning:** The application was built without the use of prepared statements for SQL execution, allowing for trivial SQL injection by manipulating query strings and form data.
**Prevention:** Always use prepared statements (`$stmt = $conn->prepare()`) with parameterized queries (`$stmt->bind_param()`) when incorporating user input into SQL queries. Never interpolate variables directly into SQL strings.
