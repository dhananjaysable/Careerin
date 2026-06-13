## 2024-05-18 - Fix SQL Injection in apply.php
**Vulnerability:** Direct string concatenation of `$_GET['id']` into SQL queries in `apply.php`. Also database internal error leakage via `$conn->error` inside standard error messages.
**Learning:** This codebase frequently constructs SQL queries dynamically using unvalidated user inputs from URL parameters and session variables, and outputs raw database errors on query failure.
**Prevention:** Always use `mysqli` prepared statements to securely bind user inputs, ensuring proper type casting (e.g., `'i'` for integer IDs), and never output raw `$conn->error` messages to the user.
