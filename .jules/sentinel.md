
## 2024-06-15 - SQL Injection in Search Parameters
**Vulnerability:** Direct string concatenation of `$_GET` variables (`$_GET['search']`) into SQL queries in `search.php`.
**Learning:** The codebase frequently uses this direct interpolation pattern even for simple queries, completely bypassing input sanitization and enabling trivial SQL injection, especially in `LIKE` clauses and `LIMIT` offsets.
**Prevention:** Always use `mysqli` prepared statements with `$stmt->bind_param()`, ensuring proper type binding (e.g., `'i'` for integer parameters like `LIMIT` offsets and `'s'` for strings), and explicitly cast pagination inputs like `$_GET['page']` to `(int)`.
