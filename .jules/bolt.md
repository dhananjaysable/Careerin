## 2024-05-20 - Inefficient Row Counting Anti-Pattern
**Learning:** The codebase has historically suffered from an inefficient row counting anti-pattern where entire tables are fetched using `SELECT *` followed by checking `$result->num_rows`.
**Action:** Use `SELECT COUNT(*) AS total` to reduce O(N) memory usage and data transfer to O(1). Ensure result sets are safely evaluated before fetching data (e.g., `if ($result && $row = $result->fetch_assoc())`) to prevent undefined array key warnings or fatal errors on failed queries.
