# Deployment Guide — Aiven (MySQL) + Render (app)

This guide takes the repository from "works on my machine" to a **live URL**, using
two free managed services:

| Piece        | Service                                                         | Cost |
| ------------ | --------------------------------------------------------------- | ---- |
| **Database** | [Aiven for MySQL](https://aiven.io/mysql)                       | Free |
| **App**      | [Render](https://render.com) — Docker web service               | Free |

Nothing in the code needs to change: the app reads its configuration from
environment variables (`config/config.php`), so the same image that runs locally
runs in the cloud.

---

## Part 1 — Deploy the database on Aiven

### 1.1 Create the service

1. Go to **<https://aiven.io>** and sign up (email, Google or GitHub — no card required).
2. In the console click **Create service** → choose **MySQL**.
3. Pick the **Free** plan and the cloud/region closest to you.
4. Give the service a name (e.g. `students-db`) and click **Create service**.
5. Wait until the service status is **Running** (a minute or two).

> On the free plan Aiven creates a default database called **`defaultdb`** and a
> user called **`avnadmin`**.

### 1.2 Copy the connection details

Open the service → **Overview** tab and note:

| Setting      | Where to find it                     |
| ------------ | ------------------------------------ |
| **Host**     | Overview → *Host*                    |
| **Port**     | Overview → *Port*                    |
| **User**     | `avnadmin`                           |
| **Password** | click **Show** next to *Password*    |
| **CA cert**  | **Download** next to *CA certificate* (optional but recommended) |

Also find the **Database name** you will use (`defaultdb` unless you change it).

### 1.3 Import the schema and seed data

Install the MySQL client if you don't have it, then from the repository root run:

```bash
mysql -h <HOST> -P <PORT> -u avnadmin -p --ssl-mode=REQUIRED < sql/students_db.sql
```

The script creates a database named `students_db`, the `students` table, and
12 sample rows. If your Aiven user cannot `CREATE DATABASE`:

1. In the Aiven console open the MySQL service → **Databases** → **Create database**
   and name it `students_db`, **or** simply reuse `defaultdb`.
2. Edit `sql/students_db.sql`: delete the `CREATE DATABASE …;` and `USE …;` lines
   and run the remaining `CREATE TABLE` / `INSERT` statements against the chosen
   database:
   ```bash
   mysql -h <HOST> -P <PORT> -u avnadmin -p --ssl-mode=REQUIRED <DATABASE> < sql/students_db.sql
   ```
3. Remember the database name — it becomes `DB_NAME` on Render.

Aiven requires **TLS**, which the app enables with `DB_SSL=true`.

---

## Part 2 — Deploy the application on Render

### 2.1 Push the code to GitHub

Make sure `main` is pushed (see the repository's README for the branch workflow):

```bash
git push -u origin main
```

### 2.2 Create the web service

**Option A — Blueprint (fastest, uses `render.yaml`)**

1. Sign up / log in at **<https://render.com>** with GitHub.
2. **New +** → **Blueprint** → select the `php-mysql-crud` repository → **Connect**.
3. Render reads `render.yaml` and prompts for the values marked *sync: false*:
   - **DB_HOST** — Aiven host
   - **DB_USER** — `avnadmin`
   - **DB_PASS** — Aiven password
4. Confirm the other defaults (`DB_PORT`, `DB_NAME`, `DB_SSL=true`) and click **Apply**.

**Option B — Manual Docker web service**

1. **New +** → **Web Service** → connect the repository.
2. **Language/Runtime:** `Docker` · **Instance type:** `Free`.
3. Under **Environment**, add:

   | Key        | Value                          |
   | ---------- | ------------------------------ |
   | `APP_NAME` | `Student Records`              |
   | `APP_DEBUG`| `false`                        |
   | `DB_HOST`  | your Aiven host                |
   | `DB_PORT`  | your Aiven port                |
   | `DB_NAME`  | `students_db`                  |
   | `DB_USER`  | `avnadmin`                     |
   | `DB_PASS`  | your Aiven password            |
   | `DB_SSL`   | `true`                         |

4. Click **Create Web Service**.

### 2.3 (Optional) Verify the Aiven server certificate

By default the app negotiates TLS without pinning the certificate. To pin it:

1. Upload Aiven's `ca.pem` as a **Secret File** in Render
   (render.yaml name: `ca.pem`; it is mounted at `/etc/secrets/ca.pem`).
2. Add an environment variable `DB_SSL_CA = /etc/secrets/ca.pem`.

### 2.4 You're live 🎉

Render builds the Docker image and, when the deploy finishes, gives you a URL like:

```
https://php-mysql-crud.onrender.com
```

Open it — the student list loads from the Aiven database.

---

## Notes, limits & troubleshooting

- **Free services sleep.** A Render free web service spins down after ~15 minutes
  of inactivity; the next request takes 30–60 seconds to wake. This is normal.
- **`Database connection failed`** → re-check `DB_HOST`, `DB_PORT`, `DB_USER`,
  `DB_PASS`, `DB_NAME`, and make sure `DB_SSL=true`.
- **`Access denied`** → wrong password, or the database name doesn't exist yet
  (see step 1.3).
- **`Unknown database 'students_db'`** → the import didn't create the database;
  either create it in Aiven or set `DB_NAME=defaultdb`.
- **TLS errors** → keep `DB_SSL=true`; PHP only needs a CA file if you choose to
  pin the certificate (step 2.3).
- **First build is slow** → Docker has to pull the base image and install the
  `pdo_mysql` extension. Later builds are cached.
