## 2024-07-30 - N+1 Query Anti-Pattern in PHP/MySQL loops
**Learning:** Found an N+1 query anti-pattern in the PHP loops iterating over MySQL results in `index.php` and `search.php`. The nested while-loop query strategy is prevalent, executing multiple queries where one `INNER JOIN` would suffice, crippling performance.
**Action:** When fixing performance issues in PHP MySQL loops, look for nested queries and replace them with `INNER JOIN` queries where possible.
