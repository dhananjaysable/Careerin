## 2024-05-26 - Optimized O(N) Row Count Queries
**Learning:** The codebase has an inefficient anti-pattern where row counts are fetched by retrieving all table data with `SELECT *` and then checking `$result->num_rows` (an O(N) operation for memory and database transfer).
**Action:** Always replace this pattern with `SELECT COUNT(*) AS total` to reduce the complexity to O(1) and improve performance for dashboard summary metrics.
