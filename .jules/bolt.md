## 2024-06-04 - MySQL num_rows performance anti-pattern
**Learning:** The codebase repeatedly uses `SELECT * FROM table` followed by `$result->num_rows` purely to get a row count (especially in dashboards like `admin/dashboard.php`, `index.php`, and `company/index.php`). This transfers all rows and columns to PHP just to count them, which is incredibly inefficient on large tables.
**Action:** Replace `SELECT * FROM table` with `SELECT COUNT(*) AS count` for counting queries and fetch the result, preventing data transfer overhead.
