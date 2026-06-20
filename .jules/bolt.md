## 2024-05-18 - N+1 Query in Job Posts
**Learning:** Found an N+1 query issue where the backend retrieves all job posts, then in a while loop retrieves the company info for each post. This causes a ton of unnecessary database requests.
**Action:** Used an `INNER JOIN` query to fetch both the job posts and the company information in a single query.
