# Student Records — PHP &amp; MySQL CRUD Application

A small but complete **Create / Read / Update / Delete** web application built with
**vanilla PHP 8** and **MySQL 8**, written to be run locally (XAMPP / MAMP / Docker)
and deployed to the cloud (Render + Aiven) without any code changes.

> **Assignment deliverable.** This repository contains the full source code, the
> exported database (`sql/students_db.sql`), Docker + cloud deployment configuration,
> and a clean, branch-based Git history.

---

## Live deployment

- **Application (live):** https://php-mysql-crud-hv26.onrender.com
- **Database:** [Aiven for MySQL](https://aiven.io/mysql) — managed, TLS required

The app runs as a Docker web service on Render and connects to the Aiven instance
over TLS using the environment variables in [`render.yaml`](render.yaml).
Render's free tier sleeps after inactivity, so the first request may take ~50
seconds to wake the instance.

---

## Table of contents

- [Features](#features)
- [Live deployment](#live-deployment)
- [Tech stack](#tech-stack)
- [Project structure](#project-structure)
- [The `students` table](#the-students-table)
- [Routes](#routes)
- [Run it locally](#run-it-locally)
  - [Option A — Docker (recommended)](#option-a--docker-recommended)
  - [Option B — XAMPP / MAMP](#option-b--xampp--mamp)
- [Deployment](#deployment)
- [Security notes](#security-notes)
- [Git workflow](#git-workflow)
- [Author](#author)

---

## Features

- ✅ **Create** new students through a validated form
- ✅ **Read** a paginated-in-spirit list with live **search**, plus a single-record detail view
- ✅ **Update** existing records
- ✅ **Delete** records using a safe, POST-only endpoint with a confirmation prompt
- 🔍 Search across name, email and course
- 🛡️ **Prepared statements** everywhere (real PDO prepares — no string-built SQL)
- 🛡️ **CSRF protection** on every state-changing form
- 🛡️ Server-side validation with friendly, per-field error messages
- 🔒 Output escaped on every page (XSS-safe)
- 🎨 Dependency-free responsive CSS — no build step, works offline
- 🐳 One-command local stack via Docker Compose
- ☁️ Ready for Render (Docker) + Aiven (managed MySQL)

## Tech stack

| Layer      | Technology                                     |
| ---------- | ---------------------------------------------- |
| Language   | PHP 8.3 (PDO / MySQLi-free, pure PDO)          |
| Database   | MySQL 8.0 (`utf8mb4`)                          |
| Web server | Apache 2.4 (via the official `php:8.3-apache`) |
| Front end  | Semantic HTML5 + hand-written CSS              |
| Containers | Docker / Docker Compose                        |
| Hosting    | Render (app) + Aiven (database)                |

## Project structure

```
php-mysql-crud/
├── config/
│   └── config.php              # App + DB settings (read from env vars)
├── src/
│   ├── Database.php            # PDO connection (singleton)
│   ├── Student.php             # Model: queries + validation
│   └── helpers.php             # env(), escaping, CSRF, flash messages
├── public/                     # ← web root (the only exposed directory)
│   ├── index.php               # READ: list + search
│   ├── view.php                # READ: single record
│   ├── create.php              # CREATE
│   ├── edit.php                # UPDATE
│   ├── delete.php              # DELETE (POST only)
│   ├── assets/css/style.css
│   └── partials/
│       ├── header.php
│       ├── footer.php
│       └── form.php            # shared form fields
├── sql/
│   └── students_db.sql         # exported schema + seed data
├── docker/
│   └── start.sh                # entrypoint (binds Apache to $PORT)
├── docs/
│   └── screenshots/            # UI screenshots used in this README
├── Dockerfile
├── docker-compose.yml
├── render.yaml                 # Render Blueprint
├── .env.example
├── DEPLOYMENT.md               # step-by-step cloud deploy guide
└── README.md
```

Keeping `config/` and `src/` **outside** the web root means the application code
and configuration can never be requested directly over HTTP.

## The `students` table

| Column            | Type                                        | Notes                       |
| ----------------- | ------------------------------------------- | --------------------------- |
| `id`              | `INT UNSIGNED AUTO_INCREMENT`               | Primary key                 |
| `first_name`      | `VARCHAR(60)`                               | Required                    |
| `last_name`       | `VARCHAR(60)`                               | Required, indexed           |
| `email`           | `VARCHAR(120)`                              | Required, **unique**        |
| `phone`           | `VARCHAR(20)`                               | Optional                    |
| `course`          | `VARCHAR(80)`                               | Required, indexed           |
| `enrollment_date` | `DATE`                                      | Required                    |
| `status`          | `ENUM('active','inactive','graduated')`     | Defaults to `active`        |
| `created_at`      | `TIMESTAMP`                                 | Auto                        |
| `updated_at`      | `TIMESTAMP`                                 | Auto-updates on change      |

## Routes

| Route          | Method     | Purpose                         |
| -------------- | ---------- | ------------------------------- |
| `index.php`    | GET        | List &amp; search students      |
| `view.php?id=` | GET        | Show one student                |
| `create.php`   | GET / POST | Show form / create a student    |
| `edit.php?id=` | GET / POST | Show form / update a student    |
| `delete.php`   | POST       | Delete a student                |

## Run it locally

### Option A — Docker (recommended)

Requires [Docker Desktop](https://www.docker.com/products/docker-desktop/).

```bash
git clone https://github.com/deevonjoseph/php-mysql-crud.git
cd php-mysql-crud
docker compose up --build
```

Then open **<http://localhost:8080>**.

The MySQL container creates and seeds `students_db` automatically the first time
it starts. Data persists in a named volume; wipe it with
`docker compose down -v`.

### Option B — XAMPP / MAMP

1. Copy the project into your web directory
   (e.g. `C:\xampp\htdocs\php-mysql-crud`).
2. Start **Apache** and **MySQL** from the XAMPP control panel.
3. Import the database — either use phpMyAdmin → *Import* → `sql/students_db.sql`,
   or from a terminal:
   ```bash
   mysql -u root -p < sql/students_db.sql
   ```
4. Make sure `config/config.php` (or your environment) points at your database.
   The XAMPP defaults are `DB_HOST=127.0.0.1`, `DB_USER=root`, `DB_PASS=` (empty).
5. Visit **<http://localhost/php-mysql-crud/public/>**.

## Deployment

The application and the database run as two separate managed services:

- **Database → Aiven for MySQL** (free tier)
- **Application → Render** (Docker web service, free tier)

A complete, click-by-click walkthrough lives in **[DEPLOYMENT.md](DEPLOYMENT.md)**.
The short version:

1. Create a free **Aiven** MySQL service and copy its connection details.
2. Import `sql/students_db.sql` into it.
3. In **Render**, create a **Blueprint** from this repo (`render.yaml`) or a Docker
   web service, and set the `DB_*` environment variables.
4. Open the generated URL — the CRUD app is live.

## Security notes

- All SQL uses **bound parameters** with `PDO::ATTR_EMULATE_PREPARES => false`.
- Every mutating form is protected by a per-session **CSRF token** (`hash_equals`).
- All dynamic output passes through `htmlspecialchars()`.
- Delete is **POST-only**, so it cannot be triggered from a link or crawler.
- Credentials live in **environment variables**, never in the repository.

## Git workflow

Development followed a feature-branch workflow; each feature was merged into
`main` through a pull request:

| Branch                        | Purpose                                   |
| ----------------------------- | ----------------------------------------- |
| `feature/project-scaffold`    | Config, PDO database layer, Student model |
| `feature/ui-styling`          | Responsive stylesheet and shared partials |
| `feature/crud-operations`     | Create / Read / Update / Delete + search  |
| `feature/docker-and-deploy`   | Dockerfile, Compose, Render blueprint     |
| `feature/documentation`       | README, deployment guide, SQL export      |

## Author

**deevonjoseph** — [github.com/deevonjoseph](https://github.com/deevonjoseph)

Released under the [MIT License](LICENSE).
