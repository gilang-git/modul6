# Catatan proyek (Codelab Modul 6)

- `backend/`: salinan Codelab Modul 5 (Laravel 12, SQLite). Perintah server/test/composer ada di `backend/AGENTS.md`.
- `frontend/`: HTML/CSS/JS murni tanpa build. Base URL API di `frontend/js/config.js`; semua request lewat `apiFetch()` di `frontend/js/api.js`.
- Frontend harus dilayani di port 5500 (sesuai `allowed_origins` di `backend/config/cors.php`):
  `python3 -m http.server 5500 --bind 127.0.0.1` dari folder `frontend`.
- Tes E2E manual dengan Playwright memakai Google Chrome terpasang (`/Applications/Google Chrome.app`) via `playwright-core`.
