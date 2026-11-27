# Apex Sports Club Management System

A complete, responsive, database-driven **Sports Club Management System** built with **HTML5, CSS3, Bootstrap 5, JavaScript, Core PHP, and MySQL** for a BSc Software Systems Web Technologies project.

---

## Live Links & Repository

- **GitHub Repository:** `<YOUR_GITHUB_REPOSITORY_URL>`
- **Live Cloud Deployment URL:** `<YOUR_RENDER_DEPLOYMENT_URL>`

---

## Key Features

### Public Portal
- **Home Page (`index.php`):** Hero banner, live database statistics (members, sports, upcoming events), club introduction, featured sports, facilities showcase, and upcoming tournaments.
- **About Us (`about.php`):** Club heritage, vision & mission, achievements, and dynamic sports infrastructure overview.
- **Sports & Activities (`sports.php`):** Live search & category filtering across Cricket, Football, Basketball, Volleyball, Badminton, Tennis, and Athletics (dynamically loaded from MySQL).
- **Events & Tournaments (`events.php`):** Live search & category filter, tournament venue/date details, and one-click member registration with live registration status badges.
- **Contact Us (`contact.php`):** Club contact details and enquiry form saved directly to MySQL (`contact_messages`).

### Member Portal
- **Registration (`register.php`):** Full member registration (name, email, phone, DOB, gender, address, sport selection, membership plan, registration date, password confirmation) with transaction-safe `users` + `memberships` inserts.
- **Authentication (`login.php`, `logout.php`):** Secure `password_verify()` login, session regeneration, role-based routing, and password visibility toggles.
- **Member Dashboard (`dashboard.php`):** View & update permitted profile details, inspect sport membership status, enroll in additional sports, register for upcoming events, and cancel pending event registrations.

### Admin Console (`admin/`)
- **Overview (`admin/index.php`):** Live MySQL KPI totals (registered members, sports categories, events, event registrations, pending approvals, enquiries) and recent registrations.
- **Members Management (`admin/members.php`):** Search members, edit member profiles, update sport membership statuses (`Pending`, `Active`, `Suspended`, `Expired`), and delete members with confirmation modal.
- **Sports CRUD (`admin/sports.php`):** Add, edit, and delete sports categories, coaches, facilities, and schedules.
- **Events CRUD (`admin/events.php`):** Create, edit, and delete tournaments and selection trials.
- **Event Registrations (`admin/registrations.php`):** Review member event sign-ups and update statuses (`Pending`, `Approved`, `Rejected`, `Cancelled`).
- **Contact Enquiries (`admin/messages.php`):** Read and manage submitted enquiries.

---

## Technology Stack

- **Frontend:** HTML5, CSS3 (Dark Navy, White & Electric Green theme), Bootstrap 5.3, Bootstrap Icons, Vanilla JavaScript
- **Backend:** Core PHP 8.2, PDO with prepared statements (`ATTR_EMULATE_PREPARES => false`), PHP Sessions, CSRF tokens, `password_hash()` / `password_verify()`
- **Database:** MySQL (`sports_club_db`, InnoDB, `utf8mb4`, foreign key constraints)
- **Version Control:** Git & GitHub (`main` and `development` branches)
- **Cloud Deployment:** Docker (`php:8.2-apache`) on Render + Cloud MySQL

---

## Project Folder Structure

```text
sports-club-management/
├── actions/
│   ├── admin_event_action.php
│   ├── admin_member_action.php
│   ├── admin_message_action.php
│   ├── admin_registration_action.php
│   ├── admin_sport_action.php
│   ├── contact_action.php
│   ├── event_register_action.php
│   ├── login_action.php
│   ├── profile_action.php
│   └── register_action.php
├── admin/
│   ├── events.php
│   ├── index.php
│   ├── members.php
│   ├── messages.php
│   ├── registrations.php
│   └── sports.php
├── assets/
│   ├── css/style.css
│   ├── images/*.svg
│   └── js/main.js
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   └── sports_club_db.sql
├── includes/
│   ├── admin_footer.php
│   ├── admin_header.php
│   ├── auth.php
│   ├── footer.php
│   └── header.php
├── .env.example
├── .gitignore
├── .htaccess
├── about.php
├── contact.php
├── dashboard.php
├── docker-entrypoint.sh
├── Dockerfile
├── events.php
├── health.php
├── index.php
├── login.php
├── logout.php
├── README.md
├── register.php
├── render.yaml
└── sports.php
```

---

## Local Setup Instructions (XAMPP)

1. **Install XAMPP** (PHP 8.x + MySQL/MariaDB) and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. **Copy Project Folder** into `C:\xampp\htdocs\sports-club-management`.
3. **Import Database:**
   - Open `http://localhost/phpmyadmin`.
   - Click **Import** and select `database/sports_club_db.sql` (it creates `sports_club_db`, all 6 tables, and realistic seed data).
4. **Configure Environment (Optional):**
   - By default `config/config.php` uses XAMPP defaults (`127.0.0.1`, port `3306`, DB `sports_club_db`, user `root`, empty password).
   - If your MySQL has a password, copy `.env.example` to `.env` and update `DB_PASS`.
5. **Run Application:**
   - Visit `http://localhost/sports-club-management/`.

### Seeded Demo Credentials
All seeded accounts use password: `password`
- **Admin:** `admin@apexsportsclub.com`
- **Member:** `aarav@example.com`

---

## Git & GitHub Workflow

```bash
# 1. Initialize repository and create main branch
cd sports-club-management
git init -b main
git add .
git commit -m "chore: initialize Sports Club Management System structure and schema"

# 2. Create development branch for feature work
git checkout -b development
git add assets/ includes/ config/
git commit -m "feat: add responsive navy-green UI theme, database PDO config, and auth helpers"

git add index.php about.php sports.php events.php contact.php register.php login.php logout.php dashboard.php actions/ admin/
git commit -m "feat: implement member registration, dashboards, and admin CRUD modules"

# 3. Merge development into main
git checkout main
git merge --no-ff development -m "merge: integrate completed Sports Club Management System features"

# 4. Push branches to GitHub
git remote add origin https://github.com/<your-username>/sports-club-management.git
git push -u origin main
git push -u origin development
```

---

## Cloud Deployment (Render + Cloud MySQL)

Render hosts PHP applications cleanly via **Docker (`Dockerfile` + `render.yaml`)**. Because Render provides managed PostgreSQL rather than managed MySQL, pair the Render Web Service with a managed cloud MySQL database (such as **Aiven for MySQL** or **TiDB Cloud**).

1. Create a MySQL database named `sports_club_db` on your cloud MySQL provider and import `database/sports_club_db.sql`.
2. Push this repository to GitHub.
3. On **Render**, click **New + &rarr; Blueprint** (or **New Web Service &rarr; Docker**) and connect your GitHub repository.
4. Set the environment variables in Render Dashboard:
   - `APP_ENV=production`
   - `DB_HOST=<your-mysql-host>`
   - `DB_PORT=<your-mysql-port>`
   - `DB_NAME=sports_club_db`
   - `DB_USER=<your-mysql-user>`
   - `DB_PASS=<your-mysql-password>`
   - `DB_SSL_CA_PEM=<paste-ca-cert-if-required-by-provider>`
5. Deploy and verify `/health.php` returns `{"status":"ok"}`.

---

## Screenshots

- *Home Page & Hero:* `docs/screenshots/home.png` *(Add screenshot after running locally/cloud)*
- *Sports & Events Filtering:* `docs/screenshots/sports.png`
- *Member Dashboard:* `docs/screenshots/member-dashboard.png`
- *Admin Console:* `docs/screenshots/admin-dashboard.png`
