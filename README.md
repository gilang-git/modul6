# Codelab Modul 6: Integrasi Frontend ke REST API Perpustakaan

Frontend JavaScript murni yang terhubung ke REST API Laravel perpustakaan (lanjutan Codelab Modul 4-5).

## Struktur folder

```
backend/    Laravel 12 REST API (lanjutan Codelab Modul 5), SQLite
frontend/
  index.html     Katalog buku, form tambah buku, tombol hapus
  login.html     Login admin (token JWT disimpan di localStorage)
  css/style.css
  js/config.js   API_BASE_URL (satu-satunya tempat base URL)
  js/api.js      apiFetch(), handleExpiredSession(), logout()
  js/form.js     showFieldErrors(), clearFieldErrors()
  js/books.js    getBooks(), submitBook(), deleteBook()
  js/login.js    login()
```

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

Akun admin: `admin@gmail.com` / `11223344` (dari `AdminSeeder`).

## CORS

`backend/config/cors.php` mengizinkan origin `http://127.0.0.1:5500`, `http://localhost:5500`, dan frontend production `https://modul6-frontend.vercel.app`. Jika frontend dijalankan di alamat lain, tambahkan alamatnya ke `allowed_origins`, lalu jalankan `php artisan config:clear`.

## Endpoint yang dipakai

| Method | Endpoint | Auth | Deskripsi |
|---|---|---|---|
| GET | /api/books?page={n} | Tidak | Daftar buku (paginasi 10 per halaman) |
| POST | /api/books | Ya (Bearer, admin) | Tambah buku (multipart, sampul opsional) |
| DELETE | /api/books/{id} | Ya (Bearer, admin) | Hapus buku |
| POST | /api/auth/login | Tidak | Login, mengembalikan token JWT |
| POST | /api/auth/logout | Ya (Bearer) | Mengakhiri sesi login |
