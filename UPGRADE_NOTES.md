# Upgrade Notes

## Inventory

- Project: ownit-bench/guestbook
- Current PHP requirement: >=7.0 (runs on PHP 7.4 in this environment)
- Composer dev requirement: phpunit/phpunit ^9.6
- No explicit PHP version lock; will be upgraded to PHP 8.4.

## Security findings

## Security findings

- **Weak hash**: `admin.php` uses `md5()` for password storage – insecure.
- **SQL injection**: `admin.php` builds SQL with raw `$u` and `$p` values.
- **GET state‑changing actions**: `admin.php` deletes/hides entries via GET.
- **Deprecated/removed functions** in `lib/functions.php`: `get_magic_quotes_gpc()`, curly‑brace string offset, `each()`, `create_function()`, reversed `implode()` arguments, `${var}` syntax.
- **Missing extensions**: `ext-session` and `ext-filter` are used but not required in `composer.json`.
- **Tainted `extract()`** usage in `lib/functions.php`.
- **PHPCompatibility warnings** in vendor code (e.g., `T_VOID_CAST`).
- **Mixed/undefined types** reported by Psalm throughout the codebase.

*These findings are recorded here; fixes will be applied in subsequent steps.*
