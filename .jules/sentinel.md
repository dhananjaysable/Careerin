## 2024-05-24 - SQL Injection in Numeric Identifiers
**Vulnerability:** SQL injection via unsanitized `$_GET['id']` concatenated directly into SQL queries for numeric columns.
**Learning:** Using raw `$_GET` variables directly inside SQL strings is a common pattern in this legacy codebase that leads to critical vulnerabilities.
**Prevention:** Always sanitize untrusted input. For numeric columns, applying an `(int)` typecast is a minimal and effective mitigation.
