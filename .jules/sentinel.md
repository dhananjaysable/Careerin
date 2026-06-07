## 2024-05-24 - SQL Injection in Search Filters
**Vulnerability:** SQL Injection in `search.php` due to direct concatenation of `$_GET['search']` and `$_GET['filter']` into SQL queries.
**Learning:** Even simple filters and search endpoints can be critical injection points if prepared statements aren't used.
**Prevention:** Always use `mysqli` prepared statements (`prepare()`, `bind_param()`, `execute()`) for all user input incorporated into queries.
