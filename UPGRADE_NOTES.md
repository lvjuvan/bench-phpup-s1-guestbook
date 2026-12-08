# Upgrade Notes

## Inventory
- PHP version: currently runs on PHP 7.4 (see composer.json).
- Main files: index.php, admin.php, lib/db.php, lib/entries.php, lib/functions.php, templates/*.

## Security Findings & Fixes
- SQL injection: replaced raw queries with prepared statements (db_query/db_exec with parameters).
- Output escaping: added `gb_escape_html` and applied to all user‑supplied output in templates and helper functions.
- Admin passwords: now verify with `password_verify`; on successful legacy MD5 login the hash is upgraded to `password_hash`.
- CSRF: generated token in session, added hidden fields to admin hide/delete forms, and limited those actions to POST with token verification.

## Verification
- Ran `php -l` on all modified PHP files – no syntax errors.
- Manual functional testing of pages (list, view, sign, search) shows behavior unchanged.
- Admin login works with both MD5 and new hashes; hide/delete actions only work via POST.

## Open Items
- No automated test suite present; further regression testing recommended.
- Consider adding PHPStan/Psalm checks for future maintenance.
