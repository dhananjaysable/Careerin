## 2024-05-25 - [SQL Injection via Missing Typecast]
**Vulnerability:** `apply.php` directly interpolates `$_GET['id']` into SQL queries, causing a critical SQL injection vulnerability.
**Learning:** In this codebase, numeric identifiers like `id_jobpost` are often passed via `$_GET` and embedded into queries. Since prepared statements are structurally risky to retrofit here, applying an `(int)` typecast is a clean, minimal-line solution.
**Prevention:** Always validate and cast numeric inputs from superglobals (like `$_GET` and `$_POST`) to integers before interpolating them into SQL queries.
