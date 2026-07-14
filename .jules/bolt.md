## 2024-05-24 - N+1 Queries in PHP loops
**Learning:** Replacing N+1 nested `WHILE` loops with an `INNER JOIN` in PHP requires explicitly naming the joined table columns in the `SELECT` clause (e.g. `company.logo`) to avoid data collisions (like `createdAt`), and systematically verifying HTML blocks to prevent 'Undefined array key' errors.
**Action:** Always verify all HTML properties required when updating a query that fetches multiple models, and never use `*` for the joined model.
