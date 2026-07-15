## 2024-05-24 - N+1 Query Anti-Pattern
**Learning:** The codebase heavily relies on nested `while` loops executing database queries inside each iteration to fetch related entity data (e.g., company details for a job post). This creates an N+1 query bottleneck.
**Action:** Always replace nested query loops with an `INNER JOIN` and explicit column selection to avoid data collisions.
