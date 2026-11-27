# FacultyHR

FacultyHR is enabled. The module provides employee resource routes at /facultyhr and designation management at /designations. Both route groups use web, auth, active-user, and menu-access middleware.

The FacultyHR service provider loads module views and migrations. Designations store title, optional code, scale and description, active status, and soft-delete state. Employees store identity, contact, designation, employment details, salary, status, and soft-delete state. The module's routes and views implement employee and designation administration. Role access depends on configured menu grants.
