## 2024-05-28 - $result->num_rows Anti-Pattern
**Learning:** Found an inefficient pattern where the codebase fetches an entire table via `SELECT *` just to check `$result->num_rows` for a count metric. This wastes significant memory and transfer bandwidth.
**Action:** Replace `SELECT *` row counting with `SELECT COUNT(*) AS total`, evaluating the result directly to achieve O(1) performance instead of O(N).
