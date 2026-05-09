## 2024-05-18 - [O(N) memory usage for row counting]
**Learning:** Found a recurring anti-pattern where row counting is implemented by executing `SELECT *` and transferring the entire result set into PHP memory before calling `$result->num_rows`. This scales extremely poorly.
**Action:** Replaced instances of this anti-pattern in `admin/dashboard.php`, `index.php`, and `company/index.php` with `SELECT COUNT(*) AS total`, pushing the work to the database level and bringing memory usage from O(N) to O(1).
