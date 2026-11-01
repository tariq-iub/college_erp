# Performance

Authorization data is cached per user:
- role slugs
- menu IDs
- route patterns
- navigation tree

Cache invalidation is explicit after user, role, menu, user-role, and role-menu changes. This prevents role/menu queries per sidebar node and avoids recursive DB fetches during normal warm-cache navigation.

`MenuService::forUser()` performs ancestor discovery during cold cache construction; for very large menu catalogs, replace that cold-path ancestor lookup with a recursive CTE or load all active visible ancestors in a single query. Warm-cache requests avoid this path.
