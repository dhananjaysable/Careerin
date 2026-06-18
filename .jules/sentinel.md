## 2024-05-24 - SQL Injection in Direct String Interpolation
**Vulnerability:** Direct string interpolation of `$_GET['id']` in SQL queries (e.g. `WHERE id_jobpost='$_GET[id]'`) leads to critical SQL injection vulnerabilities, allowing attackers to manipulate queries, bypass logic, and access or modify unauthorized data.
**Learning:** This codebase frequently uses direct string interpolation for user inputs into SQL queries without sanitization or parameterization, representing a severe and pervasive security risk.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()` to properly sanitize and bind user inputs, completely neutralizing SQL injection risks.
