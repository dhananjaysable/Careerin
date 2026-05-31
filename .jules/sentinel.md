## 2024-05-31 - Systemic SQL Injection via Direct Parameter Concatenation
**Vulnerability:** Found `$_GET['search']` being directly concatenated into multiple queries within `search.php`.
**Learning:** The codebase has a systemic pattern of directly interpolating `$_GET` and `$_POST` variables into SQL queries instead of using prepared statements. Additionally, `mysqli` statements must properly bind integer values for limits and offsets to fully secure pagination logic.
**Prevention:** Always use parameterized queries (`prepare()`, `bind_param()`) for any user-supplied data in `mysqli`. Do not use string concatenation for dynamic queries.
