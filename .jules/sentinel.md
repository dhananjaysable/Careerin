## 2024-06-11 - [SQL Injection in state modifying GET endpoints]
**Vulnerability:** Direct concatenation of `$_GET['id']` and `$_GET['id_jobpost']` in `SELECT` and `UPDATE` queries in `company/reject.php` and `company/under-review.php`.
**Learning:** Developers are using raw GET parameters for sensitive status modifications without any input sanitization or parameterization.
**Prevention:** Use `mysqli` prepared statements with `bind_param` whenever user input is included in SQL queries, especially for critical state changes.
