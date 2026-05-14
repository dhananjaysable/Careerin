## 2026-05-14 - [Apply endpoint SQL Injection]
**Vulnerability:** SQL injection found in apply.php where $_GET['id'] was directly concatenated into an INSERT and SELECT queries, bypassing checking if the ID exists. It also improperly checked `isset($_GET)` instead of specific keys like `isset($_GET['id'])`. It leaked database structures via $conn->error upon SQL failures.
**Learning:** Legacy PHP apps using mysqli directly often suffer from raw variable injection in queries and exposing raw database errors directly to the client view.
**Prevention:** Always use parameterized queries (prepared statements) in mysqli. Implement proper key validation for superglobals (like `isset($_GET['id'])`). Never echo raw `$conn->error` to the client.
