## 2024-05-05 - SQL Injection in Job Application
**Vulnerability:** Unsanitized `$_GET['id']` interpolated directly into SQL queries in `apply.php`, combined with `echo $conn->error` leaking DB info.
**Learning:** `isset($_GET)` evaluates to true even without the expected key. Legacy code often skips both input validation and parameterization.
**Prevention:** Always use `isset($_GET['expected_key'])`, prepared statements (`$conn->prepare`), and generic error messages.
