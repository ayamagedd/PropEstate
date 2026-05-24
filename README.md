<div align="center">

<img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" />
<img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
<img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
<img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" />

<br /><br />

# 🏠 PropEstate

### A Full-Stack Laravel Real Estate Platform

*Built for the Web & Security Course — featuring role-based access, geospatial search, virtual tours, and a complete agent CRM.*

<br />

[✨ Features](#-features) · [🚀 Getting Started](#-getting-started) · [👥 User Roles](#-user-roles) · [📸 Screenshots](#-screenshots) · [🛠 Tech Stack](#-tech-stack) · [🔒 Security](#-security)

</div>

---

## 📌 Overview

**PropEstate** is a production-grade real estate platform built with **Laravel 12**, designed to connect buyers, agents, and administrators in a seamless property marketplace. It goes beyond a simple CRUD application — featuring geospatial polygon search on Google Maps, 360° virtual tours, a Kanban-style CRM for agents, and a full notification pipeline via email and Twilio SMS.

> Built as a course project for **Web & Security**, demonstrating advanced Laravel patterns, role-based authorization, queued jobs, media management, and third-party API integrations.

---

## ✨ Features

### 🔍 For Buyers
- Browse and search approved property listings with advanced filters
- **Draw polygons on Google Maps** to find properties within a custom area
- **Compare up to 4 properties** side-by-side
- **Mortgage Calculator** with balloon-payment support
- Submit inquiries directly to agents
- Leave reviews and reports on listings

### 🏢 For Agents
- Full listing management (create, edit, publish, expire)
- **Image gallery** powered by Spatie Media Library
- **360° Virtual Tours** via Pannellum viewer
- Floor plan uploads and management
- **Kanban-style CRM** for lead management
- Area-routed leads assigned automatically based on coverage zones
- **Email + Twilio SMS notifications** for new leads (via queued jobs)

### 🛡️ For Admins
- Approve or reject property listings
- Assign leads to one of several candidate agents covering the same geographic area
- Moderate reviews and user reports
- Full dashboard with platform oversight

---

## 👥 User Roles

| Role | Access Level | Key Capabilities |
|------|-------------|-----------------|
| 🛡️ **Admin** | Full platform control | Approve listings, assign leads, moderate content |
| 🏢 **Agent** | Listing & CRM management | Manage properties, receive leads, view notifications |
| 🔍 **Buyer** | Public + authenticated | Search, compare, inquire, mortgage calculator |

> Role-based access is enforced via Laravel Gates and Policies throughout the application.

---

## 🛠 Tech Stack

### Backend
| Technology | Purpose |
|-----------|---------|
| **Laravel 12** | Core framework |
| **PHP 8.2+** | Language runtime |
| **MySQL 8.0** | Primary database |
| **Laravel Queues** | Background job processing (notifications) |
| **Spatie Media Library** | Image & file management |
| **Spatie Laravel-Permission** | Role & permission management |

### Frontend
| Technology | Purpose |
|-----------|---------|
| **Blade + Tailwind CSS** | Templating & styling |
| **Alpine.js** | Lightweight interactivity |
| **Google Maps JS API** | Geospatial search & polygon drawing |
| **Pannellum** | 360° virtual tour viewer |

### Integrations
| Service | Purpose |
|---------|---------|
| **Twilio SMS** | Agent lead notifications |
| **Laravel Mail** | Email notifications |
| **Google Maps API** | Property location & area search |

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8.0+ (or SQLite for quick dev)
- Git

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/ayamagedd/PropEstate.git
cd PropEstate

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install && npm run build

# 4. Environment setup
cp .env.example .env
php artisan key:generate

# 5. Configure your database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=propestate
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations and seed the database
php artisan migrate --seed

# 7. Create storage symlink
php artisan storage:link

# 8. Start the development server
php artisan serve
```

### Queue Worker (for notifications)

```bash
php artisan queue:work
```

### Environment Variables

Add the following to your `.env` file:

```env
# Google Maps
GOOGLE_MAPS_API_KEY=your_google_maps_key

# Twilio SMS
TWILIO_SID=your_twilio_sid
TWILIO_TOKEN=your_twilio_auth_token
TWILIO_FROM=+1234567890

# Mail
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

> ⚠️ **Never commit your `.env` file.** It is already listed in `.gitignore`.

---

## 🗂️ Project Structure

```
propestate/
├── app/
│   ├── Console/Commands/      # Artisan commands (e.g. ExpireOldListings)
│   ├── Events/                # Domain events (PropertyApproved, etc.)
│   ├── Http/Controllers/      # Auth, Admin, Agent, Buyer controllers
│   ├── Models/                # Eloquent models
│   ├── Notifications/         # Email & SMS notification classes
│   └── Policies/              # Authorization policies
├── database/
│   ├── migrations/            # Database schema
│   └── seeders/               # Role, user & listing seeders
├── resources/
│   ├── views/                 # Blade templates
│   └── js/                    # Alpine.js + Google Maps scripts
├── routes/
│   ├── web.php                # Web routes
│   └── api.php                # API routes
└── tests/
    ├── Feature/               # Feature tests
    └── Unit/                  # Unit tests
```

---

## 🔒 Security

This project was built with security as a core concern (fitting for a Web & Security course):

- ✅ **CSRF Protection** on all forms
- ✅ **Role-Based Access Control** via Gates & Policies
- ✅ **SQL Injection Prevention** via Eloquent ORM & parameterized queries
- ✅ **XSS Prevention** via Blade's automatic escaping
- ✅ **Mass Assignment Protection** via `$fillable` / `$guarded`
- ✅ **Authentication** via Laravel Breeze / Fortify
- ✅ **Secrets management** via `.env` (never committed)
- ✅ **Input Validation** on all user-facing forms

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

Test coverage includes:
- `AuthenticationTest` — login, register, logout flows
- `PropertyApprovalTest` — admin approval workflow
- `RoleAuthorizationTest` — access control enforcement
- `SecurityTest` — XSS, CSRF, injection checks
- `GeospatialTest` — polygon search logic
- `MortgageCalculationTest` — calculator accuracy
- `FavoriteTest` — buyer wishlist functionality

---

## 🤝 Contributing

This is a course project, but contributions and feedback are welcome!

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 👨‍💻 Author

**Aya Magedd**
- GitHub: [@ayamagedd](https://github.com/ayamagedd)

---

## 📄 License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.

---

<div align="center">

Made with ❤️ using Laravel · Built for the Web & Security Course

⭐ Star this repo if you found it useful!

</div>

