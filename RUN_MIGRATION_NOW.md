# WAJIB: Jalankan Migration untuk Field Lokasi

## Masalah
Form create buku sudah memiliki field "Lokasi Rak" tapi field ini belum ada di database.

## SOLUSI - Jalankan Migration Sekarang

Buka terminal/command prompt di folder project dan jalankan:

```bash
php artisan migrate
```

## Yang Akan Terjadi
Migration akan menambahkan field `lokasi` ke tabel `bukus`:
- SQL: `ALTER TABLE bukus ADD COLUMN lokasi VARCHAR(255) NULL AFTER isbn;`
- Field akan bisa menyimpan data lokasi rak (contoh: "A-01", "Rak C", dll)

## Setelah Migration
1. Test create buku dengan field lokasi
2. Data lokasi akan tersimpan dengan benar
3. Tidak ada lagi error "Column not found"

## Jika Migration Gagal
Jika `php artisan migrate` tidak berfungsi, jalankan SQL manual:

```sql
ALTER TABLE bukus ADD COLUMN lokasi VARCHAR(255) NULL AFTER isbn;
```

## Verification
Setelah migration, field ini akan tersedia:
- Form: "Lokasi Rak" 
- Database: column `lokasi` di tabel `bukus`
- Controller: validasi dan penyimpanan data lokasi

**JALANKAN MIGRATION SEKARANG SEBELUM MENCOBA CREATE BUKU LAGI!**
