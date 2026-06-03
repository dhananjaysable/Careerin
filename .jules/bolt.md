
## 2024-05-24 - Optimize Counting Queries
**Learning:** The codebase frequently uses `SELECT * FROM table` and then `$result->num_rows` purely to count rows, which loads unnecessary data into memory and slows down execution.
**Action:** Always replace `SELECT *` with `SELECT COUNT(*) as count` when the goal is only to count records, and fetch the resulting aggregate scalar.
