## 2024-05-15 - [N+1 Query Pattern in PHP]
**Learning:** The application's backend logic frequently contains N+1 query patterns where related objects (like companies for jobs) are queried inside while loops. This causes significant performance degradation due to numerous database roundtrips.
**Action:** Consolidate nested SQL queries within loops into single queries using SQL JOIN operations.
