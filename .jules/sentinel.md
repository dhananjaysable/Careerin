
## 2024-05-24 - Unsafe array key access in PHP
**Vulnerability:** Checking `isset($_GET)` instead of specific keys like `isset($_GET['id'])` before accessing them.
**Learning:** Checking the superglobal itself does not prevent undefined index notices or logical bypasses if the specific keys are missing.
**Prevention:** Always validate specific expected keys before accessing them from superglobals.
