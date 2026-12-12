# TaskFlow

A clean, responsive Mini Task Manager built with **Laravel 12**, **PHP 8.2**, **MariaDB/MySQL**, **Blade**, and **Bootstrap 5**. Designed for a Full Stack Development Internship assessment, TaskFlow provides secure user authentication, full task management, real-time search and status filtering, user-scoped dashboard statistics, and a Sanctum-authenticated REST API.

---

## Main Features

- **User Registration & Authentication:** Secure registration, login, and logout using Laravel's built-in session authentication, `Hash::make()` (Bcrypt), and session regeneration.
- **Task CRUD:** Create, view, edit, and delete tasks with `title`, `description`, `status` (`Pending`, `In Progress`, `Completed`), and `due_date`.
- **Search & Status Filtering:** Search tasks by title or description, filter by status, and combine both filters with pagination preserved.
- **Dashboard Statistics:** User-specific counts for Total, Pending, In Progress, Completed, and Overdue tasks.
- **REST API with Laravel Sanctum:** Token-authenticated JSON endpoints (`/api/tasks`) with Form Request validation, `TaskResource` formatting, and `TaskPolicy` authorization.
- **User-Specific Task Ownership:** Strict `TaskPolicy` enforcement on both web and API routes so users can only access their own tasks.
- **Responsive Bootstrap 5 Interface:** Clean SaaS-style UI with mobile-friendly navigation, password visibility toggles, and a delete confirmation modal.

---

## Technology Stack

- **Backend:** Laravel 12, PHP 8.2
- **Database:** MariaDB / MySQL
- **Frontend:** Blade Templates, Bootstrap 5.3, Bootstrap Icons, Vanilla JavaScript
- **API Authentication:** Laravel Sanctum (`v4.5`)
- **Testing:** PHPUnit 11

---

## Prerequisites

- PHP `^8.2` (with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)
- Composer
- MariaDB or MySQL (e.g., XAMPP on Windows)
- Git

---

## Installation (Windows / XAMPP)

1. **Clone the repository**
   ```powershell
   git clone https://github.com/kaqsa7753-dotcom/TaskFlow.git
   cd TaskFlow
   ```

2. **Install Composer dependencies**
   ```powershell
   composer install
   ```

3. **Configure environment**
   ```powershell
   copy .env.example .env
   ```
   Update `.env` with your local MariaDB/MySQL settings:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=taskflow_db
   DB_USERNAME=your_db_username
   DB_PASSWORD=your_db_password
   ```

4. **Create the MariaDB database**
   ```sql
   CREATE DATABASE IF NOT EXISTS taskflow_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Generate application key**
   ```powershell
   php artisan key:generate
   ```

6. **Run database migrations**
   ```powershell
   php artisan migrate
   ```

7. **Start the Laravel development server**
   ```powershell
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## REST API Documentation

All API endpoints are prefixed with `/api` and require a valid **Laravel Sanctum** Bearer token:
```http
Authorization: Bearer <your-sanctum-token>
Accept: application/json
```

### Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api/tasks` | List authenticated user's tasks (supports `?search=...&status=...`) |
| `POST` | `/api/tasks` | Create a new task |
| `GET` | `/api/tasks/{task}` | Retrieve a single task (owner only) |
| `PUT` / `PATCH` | `/api/tasks/{task}` | Update a task (owner only) |
| `DELETE` | `/api/tasks/{task}` | Delete a task (owner only) |

### Example Request (`POST /api/tasks`)

```json
{
  "title": "Prepare sprint demo",
  "description": "Finalize slides and test API endpoints",
  "status": "In Progress",
  "due_date": "2026-12-20"
}
```

### Example Response (`201 Created`)

```json
{
  "data": {
    "id": 1,
    "title": "Prepare sprint demo",
    "description": "Finalize slides and test API endpoints",
    "status": "In Progress",
    "due_date": "2026-12-20",
    "created_at": "2026-12-12T17:45:00+00:00",
    "updated_at": "2026-12-12T17:45:00+00:00"
  }
}
```

### HTTP Status Codes

- `200 OK` — Request succeeded
- `201 Created` — Task created
- `401 Unauthorized` — Missing or invalid Sanctum token
- `403 Forbidden` — Attempting to access another user's task
- `422 Unprocessable Entity` — Validation failed (returns JSON `errors` object)

---

## Testing

Run the full automated PHPUnit test suite:

```powershell
php artisan test
```

**Latest Automated Test Result:**
- **22 tests passed (102 assertions)** covering authentication, task CRUD, search & filtering, dashboard statistics, Sanctum API authentication, validation, and cross-user authorization.

---

## Screenshots

### Login Page
![Login Page](screenshots/login.png)

### Dashboard & Statistics
![Dashboard](screenshots/dashboard.png)

### Task List & Filtering
![Task List](screenshots/tasks.png)

---

## Development Approach & Challenges Faced

- **Incremental Architecture:** Built step-by-step—database & policy layer first, followed by session authentication, web CRUD, search/filtering/statistics, Sanctum REST API, and a custom SaaS UI.
- **Authorization & Isolation:** Enforced `TaskPolicy` on every web and API endpoint and scoped all queries through `$request->user()->tasks()` to prevent cross-user data access.
- **Offline-Ready Frontend:** When external CDN access was unavailable, replaced Bootstrap CDN dependencies with a self-contained local stylesheet (`public/css/app.css`), inline SVG icons, and vanilla JavaScript.
- **Route Naming Conflict:** Resolved a route name collision between `web.php` (`tasks.*`) and `api.php` by scoping API routes with `->names('api.tasks')`.

---

## Security Notes

- Passwords are hashed with `Hash::make()` (Bcrypt) and never stored in plain text.
- All web forms include CSRF protection (`@csrf`).
- Sessions are regenerated on login/registration and invalidated on logout.
- `TaskPolicy` enforces ownership on every web and API task action; `user_id` is always derived from `auth()->user()`.
- Never commit `.env` or real database/API credentials to version control.

---

## Project Folder Structure

```text
TaskFlow/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/TaskController.php
│   │   │   ├── AuthController.php
│   │   │   └── TaskController.php
│   │   ├── Requests/
│   │   │   ├── StoreTaskRequest.php
│   │   │   └── UpdateTaskRequest.php
│   │   └── Resources/
│   │       └── TaskResource.php
│   ├── Models/
│   │   ├── Task.php
│   │   └── User.php
│   └── Policies/
│       └── TaskPolicy.php
├── database/
│   └── migrations/
├── resources/views/
│   ├── auth/
│   ├── layouts/
│   ├── tasks/
│   └── dashboard.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── screenshots/
└── tests/Feature/
    ├── ApiTaskTest.php
    ├── AuthTest.php
    └── TaskTest.php
```

---

## Author

- **Umer Ali**
- GitHub: [https://github.com/kaqsa7753-dotcom](https://github.com/kaqsa7753-dotcom)
