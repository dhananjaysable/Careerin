## Sentinel Journal
## 2026-05-11 - [SQL Injection in company/reject.php and under-review.php]
**Vulnerability:** Found critical SQL injection vulnerability in `company/reject.php` and `company/under-review.php` where `$_GET['id']` and `$_GET['id_jobpost']` are directly interpolated into SELECT and UPDATE queries. This allows an attacker to manipulate the query, potentially bypassing the company check or affecting other job posts/users.
**Learning:** The codebase consistently interpolates unsanitized superglobals into SQL queries directly.
**Prevention:** Always use parameterized queries or cast to integers before interpolation if it is guaranteed to be an integer. For instance, using prepared statements with `mysqli`.
## 2026-05-11 - [Information Disclosure in Login]
**Vulnerability:** `checklogin.php` and `checkcompanylogin.php` expose database error messages directly to the user via `$_SESSION['loginError'] = $conn->error;` if a login fails and there's a db error. While it defaults to empty string if no error, if there is a DB error, it's leaked. Also, if there are simply no matching rows, it will print nothing (or the previous error), which is confusing and doesn't clearly say 'Invalid Email/Password'.
**Learning:** Database errors are being returned as user-facing error messages on authentication failures.
**Prevention:** Never expose raw database errors to users. Return a generic 'Invalid Email or Password' message.
