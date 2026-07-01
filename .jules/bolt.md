## 2026-07-01 - Fix N+1 Query in search.php
**Learning:** Found N+1 query patterns where `job_post` and `company` tables were queried in nested loops (e.g., `SELECT * FROM job_post` then inside loop `SELECT * FROM company`).
**Action:** Always replace nested database loops with a single `INNER JOIN` query, retaining exact column mappings via aliases or `$row1 = $row;` trick if necessary for template variables.
