## 2024-07-17 - SQL Injection in view-job-post.php
**Vulnerability:** SQL Injection via unescaped $_GET['id'] parameter passed directly to the database query in view-job-post.php.
**Learning:** Using an `(int)` cast for numeric identifiers is the minimal-line and safest solution for this codebase to avoid structural regressions from prepared statements.
**Prevention:** Always sanitize or typecast input before using it in database queries. For numeric IDs, `(int)` casting is effective.
