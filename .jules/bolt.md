## 2024-05-17 - [Optimizing Row Counting]
**Learning:** Found an anti-pattern in PHP files across `index.php`, `company/index.php`, and `admin/dashboard.php` where row counts were being fetched using `SELECT *` followed by checking `$result->num_rows`. This fetches the entire table into memory and transfers unnecessary data.
**Action:** Replaced instances of `SELECT *` combined with `$result->num_rows` with `SELECT COUNT(*) AS total` to retrieve row counts directly, significantly reducing memory usage and data transfer to O(1).
