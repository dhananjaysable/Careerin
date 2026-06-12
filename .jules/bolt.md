## 2024-05-18 - Optimized Counting Rows
**Learning:** Found a systemic pattern where the application fetches entire result sets `SELECT * FROM table` solely to count rows using `$result->num_rows`. This incurs significant memory and CPU overhead as tables grow.
**Action:** Replace `SELECT *` with `SELECT COUNT(*) AS total` across the application, especially in `index.php` and `admin/dashboard.php` to immediately reduce memory overhead and improve response times for summary pages.
