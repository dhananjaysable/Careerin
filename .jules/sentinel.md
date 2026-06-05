## 2024-05-18 - Systemic SQL Injection via $_GET/$_SESSION
**Vulnerability:** Core logic scripts (like `apply.php`) dynamically concatenate `$_GET` parameters and `$_SESSION` identifiers directly into SQL queries, bypassing any input validation. Furthermore, the application leaks raw database errors directly to the client.
**Learning:** This reveals a systemic pattern of insecure input handling and over-sharing error details within the project's data access layer.
**Prevention:** Always use parameterized statements (e.g., `mysqli->prepare()`) for all user input and strictly implement generic fallback error messages to prevent database structure disclosure.
