## 2024-05-12 - The O(N) Row Counting Anti-pattern
**Learning:** Found a recurring pattern where entire tables (or large subsets) are fetched using `SELECT * FROM table` purely to count rows via `$result->num_rows`. This is highly inefficient because it transfers all column data from the database to PHP only to count the records, resulting in O(N) memory usage and data transfer instead of O(1).
**Action:** Replace `SELECT * FROM table` with `SELECT COUNT(*) AS total FROM table` when the only goal is to count rows, and fetch the resulting `total` alias.
