## 2024-05-18 - [Optimize Row Counting]
**Learning:** Found an inefficient row counting anti-pattern where entire tables were fetched using `SELECT *` followed by checking `$result->num_rows`. This causes O(N) memory usage and data transfer.
**Action:** Replaced these patterns with `SELECT COUNT(*) AS total` to reduce memory and data transfer to O(1) for dashboard counters.
