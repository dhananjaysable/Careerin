## 2024-05-15 - Fixed SQL Injection in apply.php
**Vulnerability:** User input from $_GET['id'] was directly concatenated into SQL queries and raw SQL errors were exposed to users.
**Learning:** This repo has a pattern of not using prepared statements for simple GET requests.
**Prevention:** Use mysqli parameterized statements (e.g. `$conn->prepare()` and `$stmt->bind_param()`) for all user inputs. Do not echo `$conn->error`.
