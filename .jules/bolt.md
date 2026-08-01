## 2024-05-18 - Optimized SQL Count Queries
**Learning:** Replaced `SELECT *` with `SELECT COUNT(*)` in dashboard statistics. This avoids loading all rows into memory and reduces DB overhead significantly for simple counting.
**Action:** Always prefer `COUNT(*)` when only a count of rows is needed.
