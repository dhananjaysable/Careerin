1. **Refactor `search.php` to resolve N+1 queries**
   - The current `search.php` uses nested `while` loops to query `job_post` and `company` separately, which results in N+1 database queries.
   - I will replace this with a single `SELECT` statement using an `INNER JOIN` between `job_post` and `company`. This will significantly reduce database round-trips and memory overhead.
2. **Verify the change**
   - Run `php -l search.php` to ensure there are no syntax errors.
   - Make a test request to `search.php` using `curl` to ensure it outputs the expected HTML without fatal errors.
3. **Complete pre commit steps**
   - Complete pre-commit steps to ensure proper testing, verification, review, and reflection are done.
4. **Submit the PR**
   - Create a PR with the title "⚡ Bolt: [performance improvement] Resolve N+1 query in search.php" and document the impact.
