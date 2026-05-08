## 2024-05-24 - [Inefficient Row Counting Anti-pattern]
**Learning:** The codebase frequently uses `SELECT * FROM table` followed by checking `$result->num_rows` just to get row counts. This fetches all rows from the database into PHP memory, causing an O(N) memory and data transfer overhead.
**Action:** Always replace `SELECT * FROM ...` with `SELECT COUNT(*) AS total FROM ...` when only the number of rows is needed. This reduces memory usage and data transfer to O(1).
