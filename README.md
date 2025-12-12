# 🚀 Project Management System

Aplikasi manajemen proyek berbasis Laravel dengan sistem otorisasi berbasis peran (RBAC) yang ketat untuk organisasi kecil. Sistem ini memfasilitasi manajemen proyek, pesanan, keuangan, dan pengguna dengan kontrol akses yang granular.

---

## 📑 Daftar Isi

- [🛠 Teknologi](#-teknologi)
- [✨ Fitur Utama](#-fitur-utama)
- [📦 Requirement](#-requirement)
- [🚀 Instalasi](#-instalasi)
- [⚙️ Konfigurasi](#️-konfigurasi)
- [🔐 Test Credentials](#-test-credentials)
- [📊 Struktur Database](#-struktur-database)
- [🔑 Role & Permission](#-role--permission)
- [📖 Panduan Penggunaan](#-panduan-penggunaan)
- [🐛 Troubleshooting](#-troubleshooting)

---

## 🛠 Teknologi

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

---

## ✨ Fitur Utama

### 1. 👥 Manajemen Pengguna
- CRUD pengguna dengan role assignment
- Autentikasi & otorisasi berbasis peran
- 4 role: Super Admin, Manager, Staff, Finance

### 2. 🤝 Manajemen Pelanggan
- Kelola data pelanggan
- DataTables pagination & search

### 3. 📁 Manajemen Proyek
- Buat, edit, hapus proyek
- Status tracking & date range

### 4. ✅ Manajemen Tugas
- Assign tugas ke staff
- Priority & status tracking

### 5. 🛒 Manajemen Pesanan
- Order management & tracking
- Automatic finance record creation

### 6. 💰 Manajemen Keuangan
- Income & expense tracking
- Financial reports

### 7. 📊 Dashboard & Reporting
- Real-time statistics
- Charts visualization

### 8. 📱 Sidebar Collapsible
- Toggle sidebar dengan localStorage
- Responsive layout

---

## 📦 Requirement

- ✅ PHP >= 8.0
- ✅ Composer
- ✅ MySQL >= 8.0
- ✅ Laragon / XAMPP / Web server / Docker

---

## 🚀 Instalasi

### 1️⃣ Setup Project

```bash
cd c:\laragon\www\proyek
```

### 2️⃣ Install Dependencies

```bash
composer install
```

### 3️⃣ Generate App Key

```bash
php artisan key:generate
```

### 4️⃣ Setup Database

```sql
CREATE DATABASE proyek_db_test;
```

### 5️⃣ Konfigurasi .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=proyek_db_test
DB_USERNAME=root
DB_PASSWORD=
APP_LOCALE=id
```

### 6️⃣ Run Migrations & Seeders

```bash
php artisan migrate:fresh --seed
```

### 7️⃣ Start Development Server

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

📌 Akses aplikasi di: **http://127.0.0.1:8000**

---

## 🔐 Test Credentials

Gunakan akun test berikut untuk login:

| 👤 Username | 📧 Email | 🔑 Password | 👔 Role |
|----------|-------|----------|------|
| Super Admin | superadmin@example.com | password123 | Super Admin |
| Manager User | manager@example.com | password123 | Manager |
| Staff User | staff@example.com | password123 | Staff |
| Finance User | finance@example.com | password123 | Finance |

---

## 📊 Struktur Database

### Core Tables
- 👥 **users** - User management
- 🤝 **customers** - Customer data
- 🛒 **orders** - Order management
- 📁 **projects** - Project tracking
- ✅ **tasks** - Task assignment
- 💰 **finances** - Financial records

### Spatie Permission Tables
- 🔐 **roles** - Role definitions
- 🔑 **permissions** - Permission definitions
- 🔗 **role_has_permissions** - Role-Permission relationships
- 👥 **model_has_roles** - User-Role relationships

---

## 🔑 Role & Permission

### 🏆 Super Admin
- ✅ Full access ke semua fitur
- ✅ Manage users, roles, permissions
- ✅ View all data

### 👔 Manager
- ✅ Manage projects, customers, orders
- ✅ Assign tasks ke staff
- ✅ View reports & finances (read-only)

### 💼 Staff
- ✅ View assigned tasks
- ✅ View projects
- ✅ Create & update tasks
- ✅ Limited access

### 💳 Finance
- ✅ Manage finance records
- ✅ View reports & orders
- ❌ No edit/delete permissions

---

## 📖 Panduan Penggunaan

### 1️⃣ Login & Dashboard
1. Akses **http://127.0.0.1:8000**
2. Masukkan credentials sesuai role
3. Dashboard menampilkan statistik real-time

### 2️⃣ Manajemen Modul

#### 👥 Users (Super Admin Only)
- CRUD users dengan role assignment
- View semua users dalam sistem

#### 🤝 Customers (Manager & Super Admin)
- Manage customer data
- DataTables dengan search & pagination

#### 📁 Projects (Manager & Super Admin)
- Track projects dengan status
- Set start/end dates

#### ✅ Tasks (Staff & Above)
- Create & assign tasks
- Update status & priority
- View assigned tasks

#### 🛒 Orders (Manager & Super Admin)
- Order management
- Status tracking
- Financial tracking

#### 💰 Finances (Finance & Super Admin)
- Create income/expense records
- View transaction history
- Financial reports

#### 📊 Reports (Finance & Super Admin)
- Analytics dashboard
- Transaction history
- Financial summary

### 3️⃣ Sidebar Toggle
- Click chevron icon di top sidebar
- Sidebar collapse ke 60px width
- State tersimpan di localStorage

---

## 🐛 Troubleshooting

### ⚠️ Database Connection Error

```bash
php artisan migrate:fresh --seed
```

### ⚠️ 403 Unauthorized Error
- Login sebagai Super Admin
- Verify user permissions di database

### ⚠️ Data tidak muncul di table

```bash
php artisan view:clear
php artisan config:clear
```

Kemudian refresh browser dengan **Ctrl + F5**

### ⚠️ Cache Issues

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

---

## 📁 Project Structure

```
proyek/
├── app/
│   ├── Http/
│   │   ├── Controllers/        (9 Controllers)
│   │   └── Middleware/
│   ├── Models/                 (6 Models)
│   └── Traits/
├── database/
│   ├── migrations/             (Spatie + Custom)
│   ├── seeders/                (RolePermissionSeeder, UserSeeder)
│   └── factories/
├── resources/
│   ├── views/                  (31+ Templates)
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── users/
│   │   ├── customers/
│   │   ├── projects/
│   │   ├── tasks/
│   │   ├── orders/
│   │   ├── finances/
│   │   └── reports/
│   └── css/
├── routes/
│   └── web.php
├── storage/
├── .env
└── composer.json
```

---

## 🔄 RESTful Routes

```
🔵 Users
  GET     /users                    List all users
  GET     /users/create             Create form
  POST    /users                    Store user
  GET     /users/{id}/edit          Edit form
  PUT     /users/{id}               Update user
  DELETE  /users/{id}               Delete user

🟢 Customers
  GET     /customers                List customers
  POST    /customers                Create customer
  PUT     /customers/{id}           Update customer
  DELETE  /customers/{id}           Delete customer

🟡 Projects
  GET     /projects                 List projects
  POST    /projects                 Create project
  PUT     /projects/{id}            Update project
  DELETE  /projects/{id}            Delete project

🟠 Tasks
  GET     /tasks                    List tasks
  POST    /tasks                    Create task
  PUT     /tasks/{id}               Update task
  DELETE  /tasks/{id}               Delete task

🔴 Orders
  GET     /orders                   List orders
  POST    /orders                   Create order
  PUT     /orders/{id}              Update order
  DELETE  /orders/{id}              Delete order

💜 Finances
  GET     /finances                 List finances
  POST    /finances                 Create finance
  PUT     /finances/{id}            Update finance
  DELETE  /finances/{id}            Delete finance

📊 Reports
  GET     /reports                  View reports
```

---

## ✨ Key Features

- ✅ **RBAC** - Role-based access control dengan Spatie Permission
- ✅ **DataTables AJAX** - Server-side pagination & search
- ✅ **Bootstrap 5** - Responsive design
- ✅ **localStorage** - Sidebar state persistence
- ✅ **Permission-based** - Authorization checks on every route
- ✅ **Financial Tracking** - Income & expense management
- ✅ **Project Management** - Complete project lifecycle
- ✅ **Task Assignment** - Task tracking & management
- ✅ **Session-based** - Secure authentication

---

## 📚 Documentation & Support

- 📖 **Laravel**: https://laravel.com/docs
- 🔐 **Spatie Permission**: https://spatie.be/docs/laravel-permission
- 📊 **DataTables**: https://datatables.net/
- 🎨 **Bootstrap**: https://getbootstrap.com/
- 📈 **Chart.js**: https://www.chartjs.org/

---

## 🤝 Contributing

Kontribusi sangat diterima! Untuk kontribusi:

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📝 License

Aplikasi ini dibuat untuk kebutuhan internal organisasi kecil.

---

## 🎉 Project Info

| Informasi | Detail |
|-----------|--------|
| 📅 Last Updated | December 12, 2025 |
| 📦 Version | 1.0.0 |
| 🔧 Laravel | 12.42.0 |
| ⚙️ Status | ✅ Production Ready |
| 👨‍💻 Created By | Danang Fathurrohman |
| 🌐 Repository | [GitHub](https://github.com/danajoo01/manajemen_proyek_laravel) |

---

<div align="center">

### Made with ❤️ for Project Management

**⭐ Jika helpful, berikan star! ⭐**

</div>
