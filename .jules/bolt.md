## 2026-05-06 - [SELECT * for Row Counting]
**Learning:** Found a common anti-pattern where PHP fetches entire tables via `SELECT *` just to count rows via `$result->num_rows`. This transfers O(N) data.
**Action:** Replace with `SELECT COUNT(*) AS total` to reduce database load and memory usage to O(1).
