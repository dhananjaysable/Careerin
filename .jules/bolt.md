## 2024-05-23 - N+1 Query Anti-Pattern in PHP/MySQL loops

**Learning:** This codebase frequently exhibits the N+1 query performance anti-pattern. Developers fetch a list of items (e.g., job posts) and then execute a new query inside a `while` loop to fetch relational data (e.g., company details) for every single item. This drastically multiplies database round-trips and execution time (by ~4x in my benchmarks).

**Action:** Look for nested `while ($row = $result->fetch_assoc())` loops with internal `SELECT` statements. Refactor these into a single `INNER JOIN` query. When doing so, ensure you alias or manually assign the joined columns back to the variable expected by the existing HTML template (e.g., assigning `$row1 = $row;` if the template expects `$row1['companyname']`) to avoid breaking the UI without needing to change every echo statement.
