## 2024-04-26 - [Inefficient Row Counting]
**Learning:** Found an anti-pattern in `index.php` where dashboard statistics count rows by executing `SELECT * FROM table` and checking `$result->num_rows`. This fetches all rows into memory, which would cause severe memory and performance bottlenecks as the database grows.
**Action:** Replace `SELECT *` with `SELECT COUNT(*) AS total` for simple counting operations to ensure O(1) data transfer and memory usage instead of O(N).
