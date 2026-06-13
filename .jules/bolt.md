## 2024-05-13 - [Performance Anti-Pattern: SELECT * for counting]
**Learning:** Found a systemic pattern in the application where full tables are fetched using `SELECT *` just to get the total number of rows using `$result->num_rows` (e.g., in `admin/dashboard.php`). This pulls excessive data over the connection and wastes memory.
**Action:** Replace `SELECT *` with `SELECT COUNT(*)` to only transfer the scalar count value over the network, avoiding loading whole result sets into PHP memory.
