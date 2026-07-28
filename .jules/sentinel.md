## 2026-07-28 - Integer Typecasting for SQLi Prevention
**Vulnerability:** SQL injection via numeric identifier in $_GET['id'] directly interpolated into queries.
**Learning:** Retrofitting prepared statements for simple numeric lookups introduces structural risks and cascading errors in this codebase.
**Prevention:** Use (int) typecasting for untrusted numeric inputs (like IDs) as a safe, minimal-line pattern that neutralizes SQL injection while maintaining codebase stability.
