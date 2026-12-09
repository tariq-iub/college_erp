# Final Validation Scenarios

## Scenario A — Finance Officer
Role grants Dashboard + Finance + Student Ledgers. User cannot access Users/Roles/Activity Logs because `EnsureMenuAccess` resolves the requested named route against effective menu patterns.

## Scenario B — Multi-role union
`RbacAuthorizationTest::test_multi_role_menu_union_has_no_duplicates` proves overlapping menus collapse to unique effective IDs.

## Scenario C — direct unauthorized URL
`DirectUrlSecurityTest` explicitly requests `/admin/users` as a reports-only user and expects 403 plus `unauthorized_access_attempt`.

## Scenario D — menu removed without logout
`CacheInvalidationTest` warms authorization, detaches a Student Ledgers grant, invalidates role-member caches, and confirms access becomes false immediately.

## Scenario E — inactive role
`RbacAuthorizationTest::test_inactive_role_contributes_zero_permissions` confirms inactive roles contribute no permission.

## Environment limitation
The generated archive contains application source, migrations, tests and manifests, but **vendor dependencies are not vendored**. Run `composer install` before executing the application. The build environment used for packaging did not have Composer installed, so runtime Laravel/PHPUnit execution could not be performed there. Source-level PHP lint and archive checks are documented in `BUILD_REPORT.txt`.
