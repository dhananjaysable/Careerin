## 2024-05-18 - Database O(N) Anti-pattern
**Learning:** Found a systemic pattern where `SELECT * FROM table` is used solely to get row counts via `$result->num_rows`, pulling entire table contents over the network and into memory.
**Action:** Always replace pure row-counting `SELECT *` queries with `SELECT COUNT(*) as count` to shift the work to the DB and reduce O(N) memory/network usage to O(1). Evaluate result using `$row['count']`.
