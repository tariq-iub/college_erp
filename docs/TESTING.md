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

For query-performance observations in local:
1. enable Debugbar;
2. load dashboard/sidebar after cold cache;
3. reload after warm cache;
4. compare query counts;
5. assert navigation does not perform a query per node.

Add application-specific tests for each new menu/route family.
