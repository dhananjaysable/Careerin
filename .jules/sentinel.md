## 2025-01-28 - SQL Injection in Job Application Form
**Vulnerability:** Direct string interpolation in `apply.php` allows SQL injection via `$_GET['id']`. The parameters were directly interpolated without escaping, opening up to arbitrary SQL execution.
**Learning:** This repo has cases of direct input passed to `$_GET` and `$_POST` inside SQL statements. This requires developers to identify where parameters are implicitly bound instead of using explicit bound parameters, to ensure data does not overwrite statements.
**Prevention:** Always use parameterized statements such as `$stmt = $conn->prepare()` and `$stmt->bind_param()` instead of directly injecting user input into queries.
