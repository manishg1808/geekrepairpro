# Backend Setup

This project now uses the XAMPP MySQL database named `geekrepairpro`.

The current local database was imported from:

```text
C:\Users\ASUS\Downloads\geeksales.sql
```

After importing that dump into `geekrepairpro`, run:

```text
backend/migrations/2026_06_12_geekrepairpro_compatibility.sql
```

That migration keeps the imported `geeksales` tables and adds the columns/tables required by this website's frontend and admin panel, including products, orders, order items, admin login, settings, support tickets, and contact messages.
