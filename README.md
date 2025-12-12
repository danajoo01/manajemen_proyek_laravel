# Project Management System

Aplikasi manajemen proyek berbasis Laravel dengan sistem otorisasi berbasis peran (RBAC) yang ketat untuk organisasi kecil. Sistem ini memfasilitasi manajemen proyek, pesanan, keuangan, dan pengguna dengan kontrol akses yang granular.

##  Daftar Isi

- [Teknologi](#teknologi)
- [Fitur Utama](#fitur-utama)
- [Requirement](#requirement)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Test Credentials](#test-credentials)
- [Struktur Database](#struktur-database)
- [Role & Permission](#role--permission)
- [Panduan Penggunaan](#panduan-penggunaan)
- [Troubleshooting](#troubleshooting)

##  Teknologi

| Teknologi | Versi |
|-----------|-------|
| Laravel | 12.42.0 |
| PHP | 8.0+ |
| MySQL | 8.0+ |
| Bootstrap | 5.3.0 |
| DataTables | 1.13.7 |
| Chart.js | 4.4.0 |
| Spatie Permission | 6.23.0 |
| Yajra DataTables | 12.6.3 |

##  Fitur Utama

### 1. Manajemen Pengguna
- CRUD pengguna dengan role assignment
- Autentikasi & otorisasi berbasis peran
- 4 role: Super Admin, Manager, Staff, Finance

### 2. Manajemen Pelanggan
- Kelola data pelanggan
- DataTables pagination & search

### 3. Manajemen Proyek
- Buat, edit, hapus proyek
- Status tracking & date range

### 4. Manajemen Tugas
- Assign tugas ke staff
- Priority & status tracking

### 5. Manajemen Pesanan
- Order management & tracking
- Automatic finance record creation

### 6. Manajemen Keuangan
- Income & expense tracking
- Financial reports

### 7. Dashboard & Reporting
- Real-time statistics
- Charts visualization

### 8. Sidebar Collapsible
- Toggle sidebar dengan localStorage
- Responsive layout

##  Requirement

- PHP >= 8.0
- Composer
- MySQL >= 8.0
- Laragon / XAMPP / Web server / Docker

##  Instalasi

### 1. Setup Project
\\\ash
cd c:\laragon\www\proyek
\\\

### 2. Install Dependencies
\\\ash
composer install
\\\

### 3. Generate App Key
\\\ash
php artisan key:generate
\\\

### 4. Setup Database
\\\sql
CREATE DATABASE proyek_db_test;
\\\

### 5. Konfigurasi .env
\\\env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=proyek_db_test
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=id
\\\

### 6. Run Migrations & Seeders
\\\ash
php artisan migrate:fresh --seed
\\\

### 7. Start Development Server
\\\ash
php artisan serve --host=127.0.0.1 --port=8000
\\\

Akses di: \http://127.0.0.1:8000\

##  Test Credentials

| Username | Email | Password | Role |
|----------|-------|----------|------|
| Super Admin | superadmin@example.com | password123 | Super Admin |
| Manager User | manager@example.com | password123 | Manager |
| Staff User | staff@example.com | password123 | Staff |
| Finance User | finance@example.com | password123 | Finance |

##  Struktur Database

### Core Tables
- **users** - User management
- **customers** - Customer data
- **orders** - Order management
- **projects** - Project tracking
- **tasks** - Task assignment
- **finances** - Financial records

### Spatie Permission Tables
- roles, permissions, role_has_permissions, model_has_roles

##  Role & Permission

### Super Admin
- Full access ke semua fitur
- Manage users, roles, permissions

### Manager
- Manage projects, customers, orders
- Assign tasks ke staff
- View reports & finances

### Staff
- View assigned tasks
- View projects
- Create & update tasks

### Finance
- Manage finance records
- View reports & orders
- No edit/delete permissions

##  Panduan Penggunaan

### Login & Dashboard
1. Akses \http://127.0.0.1:8000\
2. Masukkan credentials
3. Dashboard menampilkan statistik sesuai role

### Manajemen Modul
- **Users**: Super Admin only - CRUD users dengan role assignment
- **Customers**: Manager & Super Admin - Manage customer data
- **Projects**: Manager & Super Admin - Track projects
- **Tasks**: Staff & above - Manage tasks
- **Orders**: Manager & Super Admin - Order management
- **Finances**: Finance & Super Admin - Financial tracking
- **Reports**: Finance & Super Admin - Analytics & reporting

### Sidebar Toggle
- Click chevron icon di top sidebar
- Sidebar collapse ke 60px width
- State tersimpan di localStorage

##  Troubleshooting

### Database Connection Error
\\\ash
php artisan migrate:fresh --seed
\\\

### 403 Unauthorized
- Login sebagai Super Admin
- Verify user permissions

### Data tidak muncul
\\\ash
php artisan view:clear
php artisan config:clear
\\\

### Cache Issues
\\\ash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
\\\

##  Project Structure

\\\
proyek/
 app/Http/Controllers/       (9 Controllers)
 app/Models/                 (6 Models)
 database/migrations/        (Spatie + Custom)
 database/seeders/           (RolePermissionSeeder, UserSeeder)
 resources/views/            (31+ Templates)
 routes/web.php             (RESTful Routes)
 .env                        (Configuration)
\\\

##  RESTful Routes

- GET/POST /users - User management
- GET/POST /customers - Customer management
- GET/POST /projects - Project management
- GET/POST /tasks - Task management
- GET/POST /orders - Order management
- GET/POST /finances - Finance management
- GET /reports - Reports & analytics

##  Key Features

-  RBAC dengan Spatie Permission
-  DataTables AJAX pagination
-  Responsive Bootstrap 5 UI
-  Sidebar collapse dengan localStorage
-  Permission-based authorization
-  Financial tracking & reporting
-  Project & task management
-  Session-based authentication

##  Support & Documentation

- Laravel: https://laravel.com/docs
- Spatie Permission: https://spatie.be/docs/laravel-permission
- DataTables: https://datatables.net/
- Bootstrap: https://getbootstrap.com/

---

**Last Updated:** December 12, 2025  
**Version:** 1.0.0  
**Laravel Version:** 12.42.0  
**Status:** Production Ready
**Cretaed By** Danang Fathurrohman
