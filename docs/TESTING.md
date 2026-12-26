# Testing Strategy

Included feature tests cover:
- multi-role union and de-duplication;
- inactive roles;
- inactive menus;
- hidden-active menu semantics;
- route authorization;
- direct unauthorized URL → 403 + audit entry;
- cache invalidation without user logout;
- Super Administrator bypass.

Run:
```bash
php artisan test
```

For query-performance observations locally:
1. set `APP_ENV=local`, `APP_DEBUG=true`, and `NEWDEBUGBAR_ENABLED=true`;
2. load the dashboard/sidebar after a cold cache;
3. reload after a warm cache;
4. compare query counts in New Debug Bar;
5. assert navigation does not perform a query per node.

Add application-specific tests for each new menu/route family.

Module tests live in `Modules/<Module>/tests` and run as the `Modules` suite. When running several PHPUnit processes at once, give each a different `TEST_TOKEN` environment variable, because `Storage::fake()` otherwise shares one directory.
