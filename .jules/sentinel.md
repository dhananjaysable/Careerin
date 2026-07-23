## 2024-05-23 - Fix SQL Injection in apply.php
**Vulnerability:** SQL Injection in job application endpoint (`apply.php`) via unsanitized `$_GET['id']` parameter used directly in SELECT and INSERT queries.
**Learning:** Numeric identifiers fetched from user input must be sanitized or type-casted; prepared statements are ideal, but casting to `(int)` is a minimal and effective mitigation in this codebase architecture.
**Prevention:** Always typecast untrusted numeric input to `(int)` before interpolating into SQL queries, or use parameterized queries.
