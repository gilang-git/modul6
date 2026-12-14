# Catatan proyek (Codelab Modul 6 - backend)

Laravel 12 REST API perpustakaan, salinan codelab modul 5 (lanjutan modul 4). CORS di `config/cors.php` hanya mengizinkan origin port 5500. Database: SQLite (`database/database.sqlite`).

## Lingkungan

`php` di PATH mesin ini adalah php-wasm. Direktori temp bawaannya tidak bisa ditulis, sehingga upload file dan Composer gagal kecuali diberi flag `-d`.

Di terminal interaktif pengguna, `php` adalah PHP XAMPP (`/Applications/XAMPP/bin/php`). Di sana `php artisan serve` berjalan normal, termasuk upload file.

## Perintah

Jalankan server (pengganti `php artisan serve`, yang gagal saat upload file):

```bash
php -d upload_tmp_dir="$PWD/storage/framework/cache" -d sys_temp_dir="$PWD/storage/framework/cache" -S 127.0.0.1:8000 -t public server.php
```

Jalankan test (`php artisan test` gagal karena spasi pada path proyek):

```bash
php -d sys_temp_dir="$PWD/storage/framework/cache" vendor/bin/phpunit -c phpunit.xml --testdox
```

Composer:

```bash
php -d sys_temp_dir=/private/tmp ~/.local/bin/composer <perintah>
```

## Catatan

- Test memakai SQLite `:memory:` (lihat `phpunit.xml`), jadi tidak menghapus database pengembangan.
- `paragonie/sodium_compat_ext_sodium` terpasang karena PHP di mesin ini tidak punya ekstensi sodium, yang diwajibkan `lcobucci/jwt`.
- Akun admin dari `AdminSeeder`: `admin@gmail.com` / `11223344`.
