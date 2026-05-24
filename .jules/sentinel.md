## 2024-05-24 - SQL Injection in Search Filters
**Vulnerability:** Critical SQL Injection vulnerability in `search.php` due to direct interpolation of `$_GET['search']` and `$_GET['filter']` into SQL queries.
**Learning:** Search filters taking direct input from the user must use parameterized queries to prevent SQL injections.
**Prevention:** Always use `mysqli` prepared statements with `bind_param` instead of concatenating strings.
