# CRM Project (Laravel + Vue)

This repository contains a complete CRM starter system with:

- **Laravel backend API** (token auth + CRUD for companies, contacts, deals, tasks)
- **Vue 3 frontend** (dashboard and entity management screens)

## Structure

- `backend/` → Laravel API application code
- `frontend/` → Vue + Vite SPA

## Backend setup (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

API endpoints are under `http://localhost:8000/api`.

## Frontend setup (Vue)

```bash
cd frontend
npm install
npm run dev
```

Frontend runs at `http://localhost:5173` and points to the backend API.

## Implemented CRM modules

- Authentication (register, login, logout using Sanctum token auth)
- Companies CRUD
- Contacts CRUD
- Deals pipeline CRUD (lead → won/lost stages)
- Tasks CRUD linked to deals
- Dashboard metrics (counts for each module)

## Notes

- Ensure CORS/Sanctum middleware is configured in your Laravel app shell as needed.
- This repository includes the CRM domain code and app scaffolding files, but dependency installation requires normal internet access for Composer/NPM.
