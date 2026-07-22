## 2024-05-24 - SQL Injection in Numeric Identifiers
**Vulnerability:** SQL injection via unsanitized `$_GET` and `$_SESSION` numeric parameters directly concatenated into queries in `company/reject.php`.
**Learning:** Legacy PHP codebases often concatenate inputs directly. Retrofitting prepared statements can be risky and time-consuming.
**Prevention:** For numeric identifier columns, casting untrusted input to `(int)` is a safe, minimal-line solution to neutralize SQL injection without risking structural regressions.
