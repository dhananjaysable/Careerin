## 2024-05-30 - N+1 Queries for Relational Data
**Learning:** The codebase consistently uses N+1 query loops to fetch related company data for job posts rather than utilizing SQL JOINs.
**Action:** Always search for `SELECT` queries nested inside `while` loops when optimizing data fetching paths, and consolidate them into single `JOIN` queries.
