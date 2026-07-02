## 2024-07-02 - N+1 Query and Shared Column Names
**Learning:** The codebase frequently uses nested `while` loops for N+1 queries (e.g., job_post and company). Refactoring these to `INNER JOIN` is a major performance win. However, tables often share column names (like `id_company`, `createdat`).
**Action:** When refactoring to `INNER JOIN`, explicitly select specific columns (e.g., `company.companyname, company.city`) instead of using wildcards (`company.*`) to avoid data collisions in `fetch_assoc()`.
