# Codelab Modul 6: Integrasi Frontend ke REST API Perpustakaan

Frontend JavaScript murni yang terhubung ke REST API Laravel perpustakaan (lanjutan Codelab Modul 4-5).

## Struktur folder

```
backend/    Laravel 12 REST API (lanjutan Codelab Modul 5), SQLite
frontend/
  index.html     Katalog buku; form tambah buku dan tombol hapus hanya untuk admin
  login.html     Login admin atau user (token, role, dan nama disimpan di localStorage)
  register.html  Daftar akun baru (role user), lalu otomatis login
  css/style.css
  js/config.js   API_BASE_URL (satu-satunya tempat base URL)
  js/api.js      apiFetch(), login(), logout(), handleExpiredSession(), errorMessage()
  js/form.js     showFieldErrors(), clearFieldErrors()
  js/books.js    getBooks(), submitBook(), deleteBook(), renderNavigation()
  js/login.js    Form login
  js/register.js Form daftar akun
```

## Role

| Role | Cara mendapatkan | Akses di frontend |
|---|---|---|
| admin | `AdminSeeder` | Melihat katalog, menambah buku, menghapus buku |
| user | Halaman Daftar Akun (`register.html`) | Melihat katalog saja |

Menyembunyikan form dan tombol hapus untuk user hanya untuk tampilan. Proteksi sebenarnya ada di backend (middleware `role:admin`), yang membalas 403 untuk user biasa.

## Deployment

- Backend (Railway, root directory `backend`): https://modul6-production.up.railway.app/api
- Frontend (Vercel, root directory `frontend`): https://modul6-frontend.vercel.app

`frontend/js/config.js` mengarah ke backend production. Untuk development lokal, ganti `API_BASE_URL` menjadi `http://127.0.0.1:8000/api`.

## Menjalankan

Backend:

```bash
cd backend
php artisan serve --host=127.0.0.1 --port=8000
```

Frontend: buka folder `frontend` dengan Live Server (port 5500), atau:

```bash
cd frontend
python3 -m http.server 5500 --bind 127.0.0.1
```

Lalu buka http://127.0.0.1:5500.

Akun admin: `admin@gmail.com` / `11223344` (dari `AdminSeeder`). Akun user dibuat lewat halaman Daftar Akun.

## Postman

Folder `backend/postman/` berisi collection dan dua environment:

| Environment | `base_url` |
|---|---|
| `local.postman_environment.json` (Modul 6 - Local) | `http://127.0.0.1:8000/api` |
| `production.postman_environment.json` (Modul 6 - Production) | `https://modul6-production.up.railway.app/api` |

Import collection dan kedua environment, lalu pilih environment di pojok kanan atas Postman. Nilai `base_url` dari environment menimpa nilai di collection, jadi collection tidak perlu diedit saat pindah server.

Di production, folder PUBLIC membuat akun `user@gmail.com` dan `cobaadmin@gmail.com` secara permanen, dan request upload perlu dipilihkan file lagi di tab Body.

## CORS

`backend/config/cors.php` mengizinkan origin `http://127.0.0.1:5500`, `http://localhost:5500`, dan frontend production `https://modul6-frontend.vercel.app`. Jika frontend dijalankan di alamat lain, tambahkan alamatnya ke `allowed_origins`, lalu jalankan `php artisan config:clear`.

## Endpoint yang dipakai

| Method | Endpoint | Auth | Deskripsi |
|---|---|---|---|
| GET | /api/books?page={n} | Tidak | Daftar buku (paginasi 10 per halaman) |
| POST | /api/books | Ya (Bearer, admin) | Tambah buku (multipart, sampul opsional) |
| DELETE | /api/books/{id} | Ya (Bearer, admin) | Hapus buku |
| POST | /api/auth/register | Tidak | Daftar akun baru dengan role user |
| POST | /api/auth/login | Tidak | Login, mengembalikan token JWT |
| POST | /api/auth/logout | Ya (Bearer) | Mengakhiri sesi login |
