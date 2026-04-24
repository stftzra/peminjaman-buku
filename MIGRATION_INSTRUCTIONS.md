# Migration Instructions - Add Lokasi Field

## Problem
Error: "Column not found: 1054 Unknown column 'lokasi' in 'field list'"

## Solution
Run the following command in your terminal (from the project directory):

```bash
php artisan migrate
```

## What This Migration Does
The migration file `2026_04_23_000000_add_lokasi_to_bukus_table.php` will:
- Add `lokasi` field to the `bukus` table
- Set it as nullable (optional)
- Position it after the `isbn` field

## Alternative Manual SQL
If migration doesn't work, you can run this SQL directly:

```sql
ALTER TABLE bukus ADD COLUMN lokasi VARCHAR(255) NULL AFTER isbn;
```

## After Running Migration
1. Test creating a new book
2. The "Lokasi Rak" field should now work properly
3. No more "Column not found" error

## Verification
You can verify the field was added by checking the bukus table structure:
```bash
php artisan tinker
>>> \Schema::getColumnListing('bukus');
```

The 'lokasi' field should now be in the list.
