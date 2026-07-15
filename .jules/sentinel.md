## 2024-05-24 - SQL Injection in view-job-post.php via ID Parameter
**Vulnerability:** SQL injection vulnerability in `view-job-post.php` where `$_GET['id']` was directly embedded into a SQL query.
**Learning:** Even simple lookup queries using an ID parameter can be vulnerable if input is not validated or typed correctly.
**Prevention:** Always sanitize or typecast parameters derived from user input before incorporating them into SQL queries.
