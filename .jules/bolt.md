## 2024-05-24 - N+1 Query Anti-Pattern in Pagination
**Learning:** The codebase relies on nested database queries inside while loops for rendering paginated lists (e.g., job posts and their associated companies). This is a severe N+1 query bottleneck.
**Action:** Always replace these nested loops with single optimized `INNER JOIN` queries when encountering them, while explicitly selecting required columns to prevent data collisions.
