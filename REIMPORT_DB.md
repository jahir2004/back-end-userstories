# Re-import Database

The `jamin_database.sql` has been updated with all required allergen stored procedures.

## Steps to re-import:

1. Open **MySQL Workbench**
2. Go to **File → Open SQL Script**
3. Select: `c:\schoolopdrachten\back-end\jamin3\database\createscript\jamin_database.sql`
4. Click **Execute** (or press Ctrl+Shift+Enter)
5. Confirm when prompted

## What gets refreshed:
- Database `jamin` (dropped and recreated)
- All tables: Leverancier, Product, Allergeen, ProductPerAllergeen, Magazijn, ProductPerLeverancier
- Sessions, cache, and cache_locks tables
- All stored procedures including allergen procedures (Create, Read, Update, Delete)

After import, the app will work without errors.
