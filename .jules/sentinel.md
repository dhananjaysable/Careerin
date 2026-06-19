## 2024-05-20 - Multiple Unsanitized User Input leading to SQL Injection
**Vulnerability:** Found direct string interpolation of `$_GET['search']` and `$_POST['id']` into SQL queries without escaping or parameter binding in `search.php`, `city.php`, and `state.php`.
**Learning:** This codebase frequently uses direct string concatenation or interpolation for SQL queries without using `mysqli` prepared statements or `mysqli_real_escape_string`.
**Prevention:** Use Prepared Statements (`$stmt = $conn->prepare()`, `$stmt->bind_param()`, `$stmt->execute()`) for all queries containing user input.
