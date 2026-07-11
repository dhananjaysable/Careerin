## 2024-05-19 - N+1 Query Problem in index.php and jobpagination.php
**Learning:** The application uses a classic N+1 query anti-pattern in `index.php` and `jobpagination.php` to fetch job posts and their associated company details. For every job post fetched, a separate query is executed to fetch the company details. This can lead to a significant performance bottleneck, especially if there are many job posts.
**Action:** Refactor the queries to use an `INNER JOIN` to fetch both job post and company details in a single query.
