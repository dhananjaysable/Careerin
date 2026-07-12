## 2026-07-12 - Fixed N+1 Query in Job Pagination
**Learning:** The application uses nested loops and queries to fetch related data (job post and company), causing the N+1 query performance anti-pattern. Mocks should implement `FakeConn` and `FakeResult`.
**Action:** Replaced nested queries with a single `INNER JOIN` query, explicitly selecting required columns (`job_post.*`, `company.companyname`, `company.city`, `company.logo`), and assigned `$row1 = $row;` to preserve frontend variables.
