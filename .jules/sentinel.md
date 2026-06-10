## 2024-06-10 - SQL Injection in search parameters
**Vulnerability:** Unauthenticated SQL injection found in search.php via `$_GET['search']` and `$_GET['page']` variables directly interpolated into SQL queries.
**Learning:** Systemic pattern of skipping prepared statements for `LIKE` clauses and standard string queries.
**Prevention:** Always use `mysqli` prepared statements with `bind_param` for string and integer parameters. Cast pagination parameters to integers. Ensure conditional query execution only happens if the statement was successfully initialized.
