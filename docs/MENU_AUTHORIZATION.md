# Menu Authorization

## Request flow
```mermaid
flowchart TD
 A[HTTP Request] --> B[Authentication]
 B --> C[Active User]
 C --> D[Named Route]
 D --> E[EnsureMenuAccess]
 E --> F[Active User Roles]
 F --> G[Role to Menu Union]
 G --> H{Route pattern authorized?}
 H -- Yes --> I[Controller]
 H -- No --> J[403]
 J --> K[Throttled Audit Log]
```

## Sidebar flow
```mermaid
flowchart TD
 A[User] --> B[Active Roles]
 B --> C[Menus for all roles]
 C --> D[UNION / distinct]
 D --> E[Active + Visible]
 E --> F[Add required visual ancestors]
 F --> G[Build recursive tree]
 G --> H[Remove empty parents]
 H --> I[Sort]
 I --> J[Cache]
 J --> K[Render]
```

No Blade conditional is a security control.
