## 2024-05-18 - SQL Injection and Data Leakage in Apply Job Post
**Vulnerability:** SQL Injection via unescaped `$_GET['id']` in `apply.php` and error leakage showing raw SQL queries via `$conn->error`.
**Learning:** Code executed `$_GET['id']` directly inside SQL queries without integer casting or parametrization, creating injection vulnerability. Error handling directly displayed raw query string.
**Prevention:** Always validate and typecast (`(int)`) user input used in database queries. Never echo raw SQL error logs (`$conn->error`) directly to end users.
