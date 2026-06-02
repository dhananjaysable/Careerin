## 2024-06-02 - SQL Injection Vulnerabilities
**Vulnerability:** Systemic SQL injection vulnerability found throughout the codebase. User input from `$_GET` and `$_POST` (e.g., `$_GET['search']`, `$_GET['id']`) is directly concatenated into SQL queries.
**Learning:** The legacy codebase uses `mysqli` but fails to use prepared statements (`$conn->prepare()`), relying entirely on vulnerable string concatenation instead.
**Prevention:** Implement parameterized queries (prepared statements) utilizing `$stmt = $conn->prepare()`, `$stmt->bind_param()`, and `$stmt->execute()` for all database interactions involving user input.
