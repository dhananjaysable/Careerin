## 2024-05-15 - N+1 Query in PHP
**Learning:** Found N+1 query pattern where PHP scripts fetch items, then loop over them to fetch associated relational data.
**Action:** Replace these patterns with INNER JOIN SQL queries to load the data in a single request, then alias variables to preserve HTML compatibility.
