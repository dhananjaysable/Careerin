## 2024-05-18 - SELECT * with num_rows performance anti-pattern
**Learning:** Found an anti-pattern across the codebase where `SELECT * FROM table` is used in combination with `$result->num_rows` solely to count the number of records. This loads all data into memory simply to get a count.
**Action:** Replace `SELECT *` with `SELECT COUNT(*) AS count` queries, and fetch the count directly from the result set. This is O(N) memory to O(1) memory and uses indexes more efficiently.
