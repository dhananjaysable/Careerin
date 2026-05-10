## 2024-05-24 - O(N) database counting anti-pattern
**Learning:** Found multiple instances where entire tables are fetched using `SELECT *` and then counted with `$result->num_rows`. This transfers the whole table into PHP memory just to get a count, making it an O(N) memory and bandwidth operation instead of O(1).
**Action:** Replace `SELECT *` followed by `num_rows` with `SELECT COUNT(*) AS total` to let the database do the work.
