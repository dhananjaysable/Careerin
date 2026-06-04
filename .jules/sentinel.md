## 2024-06-04 - Fix SQL injection and information leakage in job application

**Vulnerability:** The `apply.php` endpoint was vulnerable to SQL injection because `$_GET['id']` was concatenated directly into queries. In addition, it evaluated `isset($_GET)` instead of checking for specific keys, and leaked `$conn->error` output to the user upon a database failure.
**Learning:** `isset($_GET)` will evaluate to true even for an empty `$_GET` array. Database errors must not be echoed out to the user directly, as it exposes the underlying table structure to attackers.
**Prevention:** Use `isset($_GET['key'])` for validation. Always use prepared statements with properly bound parameters for any user input involved in database queries. Never use `$conn->error` in production outputs; show generic error messages instead.
