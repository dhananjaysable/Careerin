## 2024-05-24 - N+1 and Inefficient Counting

**Learning:** The codebase consistently uses `SELECT * FROM table` combined with `$result->num_rows` purely to get a count of records for dashboard statistics (e.g. `index.php`, `admin/dashboard.php`, `company/index.php`). This means it fetches all data across the wire to PHP just to count rows.

**Action:** Replace `SELECT * FROM table` with `SELECT COUNT(*) AS total FROM table` when only the row count is needed, and fetch the `total` column directly, which is significantly faster and uses less memory.
