## 2024-05-13 - [Initial Sentinel Setup]
**Vulnerability:** Widespread usage of unsanitized `$_GET` and `$_POST` variables concatenated directly into SQL queries (SQL Injection).
**Learning:** This codebase relies heavily on old-school string concatenation for SQL queries rather than prepared statements, which exposes almost every database interaction to SQLi.
**Prevention:** Always prioritize refactoring these to use `mysqli` prepared statements with parameterized queries. Start with the most critical or exposed endpoints.
