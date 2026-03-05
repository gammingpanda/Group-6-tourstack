# 🏡 TourStack — Home-Stay Finder

**INES-Ruhengeri | Advanced Web Design & Development | Assignment #2**  
**Scenario B: TourStack**

---

## 📌 Live Demo
🌐 **Live URL:** `[DEPLOY URL HERE — InfinityFree / 000webhost]`  
📁 **GitHub Repo:** `[REPO URL HERE]`

---

## 👥 Team & Roles

| Name | Role | GitHub |
|------|------|--------|
| [Name] | Team Lead + Backend (MVC) | @handle |
| [Name] | Frontend + CSS | @handle |
| [Name] | Database + Models | @handle |
| [Name] | Testing + Documentation | @handle |

---

## 🔑 Test Credentials

| Role  | Email                  | Password   |
|-------|------------------------|------------|
| Admin | admin@tourstack.rw     | password   |
| Host  | host@tourstack.rw      | password   |
| Guest | guest@tourstack.rw     | password   |

---

## 🏗️ Project Structure

```
tourstack/
├── app/
│   ├── controllers/
│   │   ├── AuthController.php
│   │   ├── StayController.php
│   │   ├── BookingController.php
│   │   └── AdminController.php
│   ├── models/
│   │   ├── StayModel.php
│   │   └── BookingModel.php
│   └── views/
│       ├── shared/   (header, footer, home, login, register, 404)
│       ├── guest/    (stays_list, stay_detail, bookings)
│       ├── host/     (dashboard, stay_form)
│       └── admin/    (dashboard, bookings, users)
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── docs/
│   ├── street-report.md
│   ├── problem.md
│   ├── stakeholders.md
│   ├── user-stories.md
│   ├── scope.md
│   ├── ui-style.md
│   ├── page-map.md
│   ├── testing.md
│   ├── AI-usage.md
│   └── wireframes/
│       └── wireframes.md
└── public/
    ├── index.php      ← FRONT CONTROLLER (entry point)
    ├── css/style.css
    ├── js/main.js
    └── images/
```

---

## ⚙️ Local Setup Instructions

### Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10.4+
- Apache / Nginx (or PHP built-in server)

### Step 1 — Clone the Repository
```bash
git clone https://github.com/YOUR_ORG/Web_Ass_2_group_#_II_A_B.git
cd Web_Ass_2_group_#_II_A_B
```

### Step 2 — Create the Database
```sql
-- In MySQL / phpMyAdmin, run:
CREATE DATABASE tourstack_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 3 — Import the Schema
```bash
mysql -u root -p tourstack_db < database/schema.sql
```
Or via phpMyAdmin: Import → select `database/schema.sql` → Go.

### Step 4 — Configure Database Connection
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'tourstack_db');
define('BASE_URL', 'http://localhost/tourstack/public');
```

### Step 5 — Set Up Web Server
**Apache (XAMPP/WAMP):**  
Place folder in `htdocs/tourstack/`  
Access via: `http://localhost/tourstack/public/index.php`

**PHP Built-in Server:**
```bash
cd public
php -S localhost:8000
# Access: http://localhost:8000/index.php
```

### Step 6 — Open in Browser
Navigate to: `http://localhost/tourstack/public/index.php`

---

## 🚀 Deployment on InfinityFree / 000webhost

1. Create a free account on InfinityFree or 000webhost
2. Create a MySQL database from their control panel
3. Upload all files via File Manager or FTP
4. Import `database/schema.sql` via phpMyAdmin in their control panel
5. Update `config/database.php` with the host-provided DB credentials and base URL
6. Access via your assigned subdomain

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8 (MVC pattern) |
| Database | MySQL + MySQLi Prepared Statements |
| Frontend | HTML5, CSS3 (custom), JavaScript (vanilla) |
| Fonts | Playfair Display + DM Sans (Google Fonts) |
| Architecture | MVC (Model-View-Controller) |

---

## ✅ Feature Checklist

- [x] 3-role auth (Host / Guest / Admin)
- [x] Home-stay CRUD for hosts
- [x] Search/filter by price and cultural tag
- [x] Booking workflow (Pending → Confirmed → Cancelled)
- [x] JS cost estimator (nights × price)
- [x] Guest booking history
- [x] Host dashboard with stats
- [x] Admin verify/unverify stays
- [x] Audit log
- [x] Responsive UI (mobile + desktop)
- [x] MySQLi prepared statements throughout
- [x] MVC architecture
- [x] All Phase 1–5 docs in `/docs`
