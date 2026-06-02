## 2023-10-27 - Dashboard counting query optimizations
**Learning:** The codebase previously used inefficient `SELECT *` queries solely to count rows using `$result->num_rows`, causing unnecessary memory overhead and O(N) fetching performance.
**Action:** When counting rows, explicitly use `SELECT COUNT(*) AS total` alongside `$result->fetch_assoc()` to drastically improve dashboard rendering times and lower memory footprint.
