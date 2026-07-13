## 2024-05-18 - Unsanitized User Input in Database Queries
**Vulnerability:** Direct concatenation of `$_GET['search']` into SQL queries in `search.php`.
**Learning:** Found multiple code paths where user input directly fed the SQL query string in filter logic branches. Proper fallback handling is essential when converting complex conditional chains to prepared statements to ensure `$stmt` variables are correctly initialized.
**Prevention:** Always use parameterized queries (`mysqli_prepare` and `bind_param`) for ANY user input, and ensure safe fallback logic is implemented so objects are valid in all code paths.
