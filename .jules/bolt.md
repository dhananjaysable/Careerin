## 2024-05-20 - N+1 Query Anti-Pattern
**Learning:** The codebase frequently uses nested `while` loops to fetch related records (e.g., fetching `company` details for each `job_post`), resulting in severe N+1 database performance bottlenecks.
**Action:** When optimizing data fetching, look for nested `while ($row = ...fetch_assoc())` loops and consolidate them using SQL `JOIN` clauses.
