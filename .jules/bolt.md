## 2024-05-30 - Replace SELECT * with SELECT COUNT(*) for totals
**Learning:** Using `$result->num_rows` after a `SELECT *` query to count total rows for statistics on a dashboard loads the entire result set into PHP's memory. This is a severe performance and memory bottleneck for large tables (like jobs or users).
**Action:** Always delegate counting to the database engine using `SELECT COUNT(*) AS total` instead of relying on PHP's result set counting mechanisms when only the total count is needed.
