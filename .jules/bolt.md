## 2024-07-27 - Avoid Memory Bloat from Statistics Counts
**Learning:** This codebase frequently uses `SELECT *` (e.g., on `job_post`, `company`, `users`) solely to read `$result->num_rows` for statistics counters on the landing page (`index.php`), resulting in an architectural anti-pattern that fetches entire tables into memory.
**Action:** Replace `SELECT *` with `SELECT COUNT(id_column) AS total` in statistics displays to drastically reduce memory overhead and data payload size.
