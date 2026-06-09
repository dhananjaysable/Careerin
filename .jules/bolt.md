## 2024-05-23 - Avoid SELECT * for counting rows
**Learning:** The codebase frequently uses `SELECT *` combined with `$result->num_rows` purely to count records (e.g., for dashboard statistics). This forces the database to fetch and send all rows, wasting memory and network bandwidth.
**Action:** Replace `SELECT * FROM table` with `SELECT COUNT(*) AS total FROM table` and fetch the integer count directly to minimize resource usage.
