## 2026-06-06 - Fix SQL Injection in search.php
**Vulnerability:** Direct concatenation of user input in SQL queries.
**Learning:** Unsanitized user inputs in search endpoints lead to critical injection vulnerabilities.
**Prevention:** Always use mysqli prepared statements with bind_param.
