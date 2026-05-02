## 2024-03-24 - N+1 Queries in PHP loops
**Learning:** The codebase frequently uses nested while loops with separate queries to fetch relational data (like job_post to company), creating N+1 query bottlenecks.
**Action:** Always check nested loops for N+1 query patterns and consolidate them into single JOIN queries.
