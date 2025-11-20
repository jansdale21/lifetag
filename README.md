# 🏥 LifeTag - Pediatric Medical Records System

A comprehensive healthcare management system built with Laravel 12, designed for pediatric clinics to manage patient information, appointments, medical records, and NFC-based patient identification.

## 📋 Table of Contents
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Status](#project-status)
- [Installation](#installation)
- [Documentation](#documentation)
- [NFC Integration](#nfc-integration)
- [Security](#security)
- [Testing](#testing)
- [License](#license)

---

## ✨ Features

### Core Features (Completed ✅)
- **👤 User Management**: Admin and parent user roles with authentication
- **👶 Patient Management**: Complete CRUD with soft deletes, verification system
- **📅 Appointment System**: Book, approve, complete, cancel appointments
- **📋 Medical Records**: Consultations, vaccinations, prescriptions, diagnoses
- **🏷️ NFC Tag Management**: Physical tag assignment, scanning, patient lookup
- **🗑️ Soft Delete System**: Restore functionality for all major entities
- **📊 Admin Dashboard**: Statistics, recent activities, quick actions
- **👨‍👩‍👧 Parent Dashboard**: View linked children, appointments, notifications

### Advanced Features (In Progress 🚧)
- **🔗 Parent-Patient Linking**: Verification workflow for parent access
- **🔔 Notifications**: Appointment reminders, status updates
- **📈 Reports & Analytics**: Patient statistics, appointment trends
- **🔍 Audit Logs**: Complete activity tracking for compliance
- **🎫 Support Tickets**: Internal support system

---

## 🛠️ Tech Stack

| Category | Technology |
|----------|-----------|
| **Backend** | Laravel 12.28.1 (PHP 8.2.12) |
| **Frontend** | Blade Templates, Tailwind CSS 4, Alpine.js |
| **Database** | MySQL 8.0 |
| **Authentication** | Laravel Sanctum 4.x |
| **Testing** | PHPUnit 11.x |
| **Code Quality** | Laravel Pint 1.x |
| **Development** | Laravel Sail 1.x |
| **NFC Integration** | Node.js tools + USB NFC readers |

---

## 📊 Project Status

**Current Progress:** 47.6% Complete (10/21 tasks)  
**Timeline:** Week 4 of 10  
**Status:** ✅ Ahead of Schedule

### Completed Milestones
- ✅ Week 1: Backend setup, frontend integration, authentication
- ✅ Week 2: Database models, admin/parent dashboards
- ✅ Week 3: Patient records, NFC system, soft deletes
- ✅ Week 4: Appointment management (50% complete)

**Next Up:** Parent Portal Features (Task 10)

See [PROJECT_TRACKER.md](PROJECT_TRACKER.md) for detailed timeline.

---

## 🚀 Installation

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+ (for NFC tools)
- USB NFC Reader (optional, for physical tags)

### Quick Start

```bash
# 1. Clone the repository
git clone https://github.com/jansdale21/lifetag.git
cd lifetag

# 2. Install PHP dependencies
composer install

# 3. Install Node.js dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lifetag_db
DB_USERNAME=lifetag_user
DB_PASSWORD=LifeTag@SecurePass2025!

# 7. Run database migrations
php artisan migrate

# 8. Seed database (optional - creates test data)
php artisan db:seed

# 9. Build frontend assets
npm run build

# 10. Start development server
php artisan serve
```

Visit: `http://localhost:8000`

**Default Credentials:**
- Admin: `admin@lifetag.com` / `password`
- Parent: `parent@lifetag.com` / `password`

### Database Security Setup

Run the SQL script to create a secure database user:

```bash
# In phpMyAdmin, execute:
database/secure_database_no_root.sql
```

See [SECURITY.md](SECURITY.md) for complete security setup.

---

## 📚 Documentation

| Document | Purpose |
|----------|---------|
| [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md) | Complete database structure (21 tables) |
| [NFC_SETUP_GUIDE.md](NFC_SETUP_GUIDE.md) | NFC tag writing and scanning setup |
| [PROJECT_TRACKER.md](PROJECT_TRACKER.md) | 10-week development timeline |
| [PROJECT_ROADMAP.md](PROJECT_ROADMAP.md) | Feature roadmap and milestones |
| [SECURITY.md](SECURITY.md) | Security implementation guide |

---

## 🏷️ NFC Integration

LifeTag uses NFC tags for instant patient identification. Physical tags can be attached to wristbands, ID cards, or keychains.

### Features
- ✅ Auto-generate unique tag UIDs
- ✅ Write UIDs to physical tags (Node.js CLI tools)
- ✅ Assign tags to patients
- ✅ Scan tags to instantly access patient records
- ✅ Track last scan time and location
- ✅ Soft delete protection

### Quick NFC Setup

```bash
# 1. Navigate to NFC tools
cd nfc-tools

# 2. Run setup
setup.bat  # Windows
./setup.sh # Mac/Linux

# 3. Write a tag
npm run write

# 4. Scan tags
npm run scan
```

**See [NFC_SETUP_GUIDE.md](NFC_SETUP_GUIDE.md) for complete instructions.**

---

## 🔒 Security

LifeTag implements multiple security layers:

### Role-Based Access Control
- **Admin**: Full system access, manage all data
- **Parent**: View only their children's data (read-only medical records)

### Security Features
- ✅ Laravel Sanctum API authentication
- ✅ Policy-based authorization (PatientPolicy, MedicalRecordPolicy, AppointmentPolicy)
- ✅ Database user with limited privileges (no DROP/ALTER)
- ✅ Audit logging for all critical actions
- ✅ Account lockout after failed login attempts
- ✅ Email verification system
- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent ORM)

**See [SECURITY.md](SECURITY.md) for implementation details.**

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AppointmentTest.php

# Run with coverage
php artisan test --coverage

# Run tests matching a pattern
php artisan test --filter=appointment
```

**Current Test Status:** ✅ 36 tests, 108 assertions, all passing

---

## 🎨 Code Quality

```bash
# Format code with Laravel Pint
vendor/bin/pint

# Check specific files
vendor/bin/pint app/Http/Controllers

# Dry run (check without fixing)
vendor/bin/pint --test
```

---

## 📦 Database Schema

**21 Tables:**
- Core: users, patients, appointments, medical_records
- Medical: vaccinations, prescriptions, diagnoses
- System: nfc_tags, notifications, audit_logs, tickets
- Laravel: cache, jobs, sessions, personal_access_tokens

**See [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md) for complete schema.**

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Run tests (`php artisan test`)
4. Format code (`vendor/bin/pint`)
5. Commit changes (`git commit -m 'Add AmazingFeature'`)
6. Push to branch (`git push origin feature/AmazingFeature`)
7. Open a Pull Request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- NFC Tools community
- All contributors

---

## 📞 Support

For issues and questions:
- Create an issue on GitHub
- Email: support@lifetag.com
- Documentation: See `/docs` folder

---

**Built with ❤️ for pediatric healthcare**
