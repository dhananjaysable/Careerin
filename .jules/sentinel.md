## 2026-05-30 - SQL Injection in Search Filters
**Vulnerability:** The search functionality in `search.php` directly concatenates user input from `$_GET['search']` into multiple SQL queries across different filter branches (`city`, `searchBar`, `experience`), enabling critical SQL injection vulnerabilities.
**Learning:** Across the application, user inputs from GET and POST requests are frequently concatenated directly into database queries without any sanitization or parameterization, representing a systemic risk pattern in the codebase.
**Prevention:** Always use parameterized queries (prepared statements) with `bind_param` for all database interactions involving user-supplied data, rather than string concatenation or relying solely on `mysqli_real_escape_string`.
