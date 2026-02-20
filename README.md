# Professional Appointment Booking System

A premium, full-stack appointment booking system built with PHP and MySQL, featuring a modern glassmorphism UI/UX design. Optimized for both desktop and mobile users (InfinityFree compatible).

## 🚀 Key Features

### 👤 User Features
- **Secure Authentication**: User registration and login.
- **Dynamic Booking**: Multi-step booking process with real-time slot availability (AJAX).
- **Personal Dashboard**: View total bookings and upcoming appointments at a glance.
- **Booking Management**: View booking history and cancel pending/confirmed appointments.
- **Glassmorphism UI**: High-contrast, transparent design optimized for dark mode.

### 🛠️ Admin Features
- **Admin Dashboard**: Real-time stats (Total Bookings Today, Upcoming, etc.).
- **Service Management**: Full CRUD operations to manage services, durations, and pricing.
- **Appointment Control**: View all entries, filter by date/service/status, and update appointment statuses.
- **Mobile Responsive**: Custom mobile navigation with hamburger menu.

## 💻 Tech Stack
- **Frontend**: HTML5, CSS3 (Custom Vanilla CSS), Bootstrap 5, FontAwesome, Google Fonts (Inter).
- **Backend**: Core PHP (Procedural/PDO).
- **Database**: MySQL.
- **Logic**: Vanilla JavaScript / AJAX (Fetch API).

## 📂 Folder Structure
```text
/admin       - Admin panel pages and layouts
/user        - User dashboard and booking flow
/config      - Database and Auth configurations
/database    - SQL schema files
/assets      - Global CSS, JS, and Icons
/ajax        - Backend handlers for real-time requests
```

## 🛠️ Setup Instructions

### 1. Local Setup (XAMPP/WAMP)
- Move the folder to `htdocs` or `www` directory.
- Create a database named `appointment_system`.
- Import `database/schema.sql`.
- Update `config/db.php` with your local credentials.

### 2. Hosting Setup (InfinityFree/Shared Hosting)
- Create a database through your Hosting Control Panel first.
- Open **phpMyAdmin**, select the new database, and import `database/schema.sql`.
- Update `config/db.php` with the host, db name, and user provided by your host.

## 🔐 Credentials
- **Admin**: `admin@example.com` / `admin123`
- **Sample User**: `user@example.com` / `user123`

## 🎨 Theme
The project uses a **Premium Dark Glassmorphism** theme:
- **Primary Color**: `#4e73df`
- **Info Color**: `#36b9cc`
- **Background**: Linear Gradient (#1e293b to #0f172a)
- **Contrast**: High-readability white/light-gray typography project-wide.

---
Developed by **Yasir Ismail**