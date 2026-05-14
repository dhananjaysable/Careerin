## 2024-05-14 - Inefficient Row Counting Anti-pattern
**Learning:** The application counts records using `SELECT *` followed by checking `$result->num_rows`, which fetches full tables into application memory, causing O(N) memory allocation and data transfer overhead.
**Action:** Always replace `SELECT * ... num_rows` with `SELECT COUNT(*) AS total` to reduce memory and data transfer to O(1) for counting operations.
