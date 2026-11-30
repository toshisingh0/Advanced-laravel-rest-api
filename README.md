# Day_ONE PRactise

Laravel REST API + Vue.js CRUD application. (1-2 line me batao ye kis cheez ka CRUD hai, jaise Products, Users, Tasks.)

## Tech Stack
- Backend: PHP, Laravel, MySQL
- Frontend: Vue.js, HTML, CSS
- Auth: Laravel Sanctum (agar use kiya hai)

## Features
- User register/login (token based)
- Create, Read, Update, Delete for <module names>
- Validation and error handling
- Pagination / search (agar hai)

## Setup

### Backend
```bash
git clone <repo-url>
cd backend
composer install
cp .env.example .env
php artisan key:generate
# .env me DB details daalo
php artisan migrate --seed
php artisan serve
```

### Frontend
```bash
cd frontend
npm install
npm run dev
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /api/register | Register user |
| POST | /api/login | Login, returns token |
| GET | /api/products | List all |
| GET | /api/products/{id} | Single record |
| POST | /api/products | Create |
| PUT | /api/products/{id} | Update |
| DELETE | /api/products/{id} | Delete |

## Screenshots
(2-3 screenshots daal do)

## Author
Toshi Singh - [GitHub](https://github.com/toshisingh0)