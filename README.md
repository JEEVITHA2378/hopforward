# HopeHarbor NGO Website — XAMPP Setup Guide

## 📁 File Structure
```
hopeharbor/
├── index.php                   ← Home page
├── database.sql                ← Run this in phpMyAdmin FIRST
├── includes/
│   ├── config.php              ← DB credentials & SITE_URL
│   ├── header.php              ← Nav + topbar
│   └── footer.php              ← Footer + JS
├── pages/
│   ├── about.php               ← About Us
│   ├── causes.php              ← All Causes + progress bars
│   ├── impact.php              ← Impact stats + volunteer form
│   ├── donate.php              ← Donation form (saves to DB)
│   └── contact.php             ← Contact form (saves to DB)
├── admin/
│   └── dashboard.php           ← View all DB entries
└── assets/
    ├── css/style.css           ← Full design system
    └── js/main.js              ← Interactions, carousel, counters
```

## ⚙️ XAMPP Setup (Step-by-Step)

### Step 1 — Copy Files
Place the `hopeharbor/` folder inside:
```
C:\xampp\htdocs\hopeharbor\
```

### Step 2 — Start XAMPP
Open XAMPP Control Panel and start:
- ✅ Apache
- ✅ MySQL

### Step 3 — Create Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click **New** (left sidebar)
3. Create database named: `hopeharbor_db`
4. Click **Import** tab
5. Choose file: `hopeharbor/database.sql`
6. Click **Go**

### Step 4 — Configure (if needed)
Open `includes/config.php` and verify:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // XAMPP default
define('DB_PASS', '');       // XAMPP default is blank
define('DB_NAME', 'hopeharbor_db');
define('SITE_URL', 'http://localhost/hopeharbor');
```

### Step 5 — Visit the Site
Open browser → `http://localhost/hopeharbor`

### Step 6 — Admin Dashboard
Open browser → `http://localhost/hopeharbor/admin/dashboard.php`

---

## 🗄️ Database Tables

| Table         | Purpose                                      |
|---------------|----------------------------------------------|
| `donations`   | Stores all donation form submissions         |
| `volunteers`  | Stores volunteer registration data           |
| `contacts`    | Stores contact form messages                 |
| `causes`      | Cause info + goal/raised amounts (live bars) |
| `testimonials`| Testimonial content for carousel             |

## 🌟 Features

- ✅ **6 Pages**: Home, About, Causes, Impact, Donate, Contact
- ✅ **Animated progress bars** — driven by real DB values
- ✅ **Counter animations** — scroll-triggered number counting
- ✅ **Testimonials carousel** — auto-plays, keyboard/dot controls
- ✅ **Volunteer registration form** — saves to MySQL
- ✅ **Donation form** — saves to MySQL, updates cause progress
- ✅ **Contact form** — saves to MySQL
- ✅ **Admin Dashboard** — view all entries by tab
- ✅ **Responsive** — mobile-friendly

## ⚠️ Production Notes
- Add authentication to `admin/dashboard.php`
- Integrate real payment gateway (Razorpay / CCAvenue)
- Enable CSRF tokens on all forms
- Move `includes/config.php` credentials to `.env`
- Enable 80G receipt email automation
