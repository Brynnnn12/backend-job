# Backend Job - Laravel API

Sistem manajemen lowongan kerja berbasis Laravel yang menyediakan API untuk mengelola perusahaan, lowongan kerja, dan pengguna dalam platform job portal.

## 📋 Daftar Isi

-   [Fitur Utama](#-fitur-utama)
-   [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
-   [Persyaratan Sistem](#-persyaratan-sistem)
-   [Instalasi](#-instalasi)
-   [Konfigurasi](#-konfigurasi)
-   [Struktur Database](#-struktur-database)
-   [API Endpoints](#-api-endpoints)
-   [Authentication](#-authentication)
-   [Authorization](#-authorization)
-   [Penggunaan API](#-penggunaan-api)
-   [Testing](#-testing)
-   [Deployment](#-deployment)
-   [Kontribusi](#-kontribusi)
-   [Lisensi](#-lisensi)

## 🚀 Fitur Utama

### 👥 Manajemen Pengguna

-   Registrasi dan login pengguna
-   Verifikasi email
-   Reset password
-   Manajemen profil pengguna

### 🏢 Manajemen Perusahaan

-   CRUD perusahaan
-   Filter perusahaan aktif
-   Upload logo perusahaan
-   Validasi kepemilikan perusahaan (hanya recruiter)

### 💼 Manajemen Lowongan Kerja

-   CRUD lowongan kerja
-   Relasi dengan perusahaan
-   Filter lowongan berdasarkan perusahaan, lokasi, dll.
-   Status lowongan (aktif, tidak aktif)

### 🔐 Sistem Keamanan

-   Authentication dengan Laravel Sanctum
-   Role-based access control (RBAC)
-   Permission-based authorization
-   API rate limiting
-   Company ownership validation (recruiters only)

#### User Roles & Permissions

-   **Seeker**: Can view companies, apply for jobs
-   **Recruiter**: Can create/manage their own company, post jobs

#### Company Authorization Rules

-   Only users with `recruiter` role can create companies
-   Users can only have one company
-   Users can only update/delete their own company
-   All authenticated users can view companies

## 🛠️ Teknologi yang Digunakan

-   **Framework**: Laravel 12.x
-   **Database**: MySQL/PostgreSQL/SQLite
-   **Authentication**: Laravel Sanctum
-   **Authorization**: Spatie Laravel Permission
-   **API Documentation**: Laravel API Resource
-   **Testing**: PHPUnit & Pest
-   **Code Quality**: Laravel Pint

## 📋 Persyaratan Sistem

### Server Requirements

-   PHP >= 8.2
-   Composer
-   Node.js & NPM (untuk frontend)
-   Database Server (MySQL/PostgreSQL/SQLite)

### PHP Extensions

-   BCMath
-   Ctype
-   Fileinfo
-   JSON
-   Mbstring
-   OpenSSL
-   PDO
-   Tokenizer
-   XML

## 📦 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/Brynnnn12/backend-job.git
cd backend-job
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi:

```env
APP_NAME="Backend Job"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=backend_job
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### 6. Storage Link (untuk file uploads)

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## ⚙️ Konfigurasi

### Environment Variables

Berikut adalah environment variables penting yang perlu dikonfigurasi:

| Variable        | Description          | Default          |
| --------------- | -------------------- | ---------------- |
| `APP_NAME`      | Nama aplikasi        | Laravel          |
| `APP_ENV`       | Environment aplikasi | production       |
| `APP_DEBUG`     | Debug mode           | false            |
| `APP_URL`       | URL aplikasi         | http://localhost |
| `DB_CONNECTION` | Tipe database        | mysql            |
| `DB_HOST`       | Host database        | 127.0.0.1        |
| `DB_PORT`       | Port database        | 3306             |
| `DB_DATABASE`   | Nama database        | laravel          |
| `DB_USERNAME`   | Username database    | root             |
| `DB_PASSWORD`   | Password database    | -                |
| `MAIL_MAILER`   | Mail driver          | smtp             |
| `MAIL_HOST`     | SMTP host            | localhost        |
| `MAIL_PORT`     | SMTP port            | 587              |

### Permission Setup

Setelah menjalankan seeder, sistem akan membuat roles dan permissions berikut:

**Roles:**

-   `seeker`: Pencari kerja (default)
-   `recruiter`: Perekrut

**Permissions:**

-   `view users`
-   `create users`
-   `edit users`
-   `delete users`
-   `view companies`
-   `create companies`
-   `edit companies`
-   `delete companies`
-   `view vacancies`
-   `create vacancies`
-   `edit vacancies`
-   `delete vacancies`

## 🗄️ Struktur Database

### Tabel Utama

#### users

```sql
- id (primary key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### companies

```sql
- id (primary key)
- user_id (foreign key)
- name (string)
- address (string)
- sector (string, nullable)
- size (string, nullable)
- website (string, nullable)
- logo (string, nullable)
- about (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### vacancies

```sql
- id (primary key)
- company_id (foreign key)
- title (string)
- description (text)
- requirements (text, nullable)
- location (string)
- type (enum: full-time, part-time, contract, freelance)
- salary_min (decimal: 10,2, nullable)
- salary_max (decimal: 10,2, nullable)
- is_active (boolean, default: true)
- created_at (timestamp)
- updated_at (timestamp)
```

## 🔗 API Endpoints

### Authentication Endpoints

#### Register

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

#### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password"
}
```

#### Logout

```http
POST /api/auth/logout
Authorization: Bearer {token}
```

#### Get User Profile

```http
GET /api/auth/user
Authorization: Bearer {token}
```

### Company Endpoints

#### Get All Companies

```http
GET /api/companies
Authorization: Bearer {token}
```

**Query Parameters:**

-   `search` (string): Search by company name or sector
-   `sector` (string): Filter by sector
-   `size` (string): Filter by company size (1-10, 11-50, 51-100, 101-500, 501-1000, 1000+)
-   `per_page` (int): Items per page (default: 15)

#### Get Company by ID

```http
GET /api/companies/{id}
Authorization: Bearer {token}
```

#### Create Company

```http
POST /api/companies
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "PT Tech Solutions",
  "address": "Jl. Teknologi No. 123, Jakarta",
  "sector": "Technology",
  "size": "51-100",
  "website": "https://techsolutions.com",
  "logo": file,
  "about": "Leading technology company in Indonesia"
}
```

**Required Fields:** `name`, `address`
**Optional Fields:** `sector`, `size`, `website`, `logo`, `about`

#### Update Company

```http
PUT /api/companies/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "PT Tech Solutions Updated",
  "address": "Jl. Teknologi No. 456, Jakarta",
  "sector": "Information Technology",
  "size": "101-500",
  "website": "https://techsolutions.co.id",
  "logo": file,
  "about": "Leading technology company providing innovative solutions"
}
```

#### Delete Company

```http
DELETE /api/companies/{id}
Authorization: Bearer {token}
```

#### Get My Company

```http
GET /api/companies/my
Authorization: Bearer {token}
```

### Vacancy Endpoints

#### Get All Vacancies

```http
GET /api/vacancies
Authorization: Bearer {token}
```

**Query Parameters:**

-   `search` (string): Search by title or description
-   `location` (string): Filter by location
-   `type` (string): Filter by type (full-time, part-time, contract, freelance)
-   `company_id` (int): Filter by company
-   `per_page` (int): Items per page (default: 15)

#### Get Vacancy by ID

```http
GET /api/vacancies/{id}
Authorization: Bearer {token}
```

#### Create Vacancy

```http
POST /api/vacancies
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Software Engineer",
  "description": "Develop and maintain web applications",
  "requirements": "PHP, Laravel, MySQL experience",
  "location": "Jakarta",
  "type": "full-time",
  "salary_min": 5000000,
  "salary_max": 10000000
}
```

#### Update Vacancy

```http
PUT /api/vacancies/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Senior Software Engineer",
  "description": "Lead development of web applications",
  "requirements": "5+ years PHP, Laravel, MySQL experience",
  "location": "Jakarta",
  "type": "full-time",
  "salary_min": 8000000,
  "salary_max": 15000000,
  "is_active": true
}
```

#### Delete Vacancy

```http
DELETE /api/vacancies/{id}
Authorization: Bearer {token}
```

## 🔐 Authentication

Sistem menggunakan Laravel Sanctum untuk authentication. Berikut adalah flow authentication:

### 1. Registrasi

User mendaftar dengan mengirim data ke endpoint `/api/auth/register`

### 2. Login

User login dengan email dan password, mendapatkan access token

### 3. Menggunakan API

Setiap request ke protected endpoint harus menyertakan header:

```
Authorization: Bearer {access_token}
```

### 4. Logout

User dapat logout untuk mencabut access token

## 🛡️ Authorization

Sistem menggunakan role-based access control dengan Spatie Laravel Permission.

### Default Roles:

-   **seeker**: Akses untuk melihat perusahaan dan melamar pekerjaan
-   **recruiter**: Akses untuk membuat/mengelola perusahaan dan posting pekerjaan

### Permissions:

-   `view users`, `create users`, `edit users`, `delete users`
-   `view companies`, `create companies`, `edit companies`, `delete companies`
-   `view vacancies`, `create vacancies`, `edit vacancies`, `delete vacancies`

## 📖 Penggunaan API

### Format Request/Response

#### Success Response

```json
{
    "status": "success",
    "message": "Operation successful",
    "data": {
        // response data
    }
}
```

#### Error Response

```json
{
    "status": "error",
    "message": "Error description",
    "errors": {
        // validation errors (jika ada)
    }
}
```

### HTTP Status Codes

-   `200`: OK - Request berhasil
-   `201`: Created - Resource berhasil dibuat
-   `400`: Bad Request - Request tidak valid
-   `401`: Unauthorized - Tidak terautentikasi
-   `403`: Forbidden - Tidak memiliki permission
-   `404`: Not Found - Resource tidak ditemukan
-   `422`: Unprocessable Entity - Validasi gagal
-   `500`: Internal Server Error - Error server

### File Upload

Untuk endpoint yang menerima file upload:

-   Gunakan `Content-Type: multipart/form-data`
-   File akan disimpan di `storage/app/public/`
-   URL file dapat diakses melalui `/storage/filename`

## 🧪 Testing

### Menjalankan Tests

```bash
# Jalankan semua tests
php artisan test

# Jalankan dengan coverage
php artisan test --coverage

# Jalankan specific test
php artisan test --filter TestName
```

### Test Structure

```
tests/
├── Feature/
│   ├── AuthTest.php
│   ├── CompanyTest.php
│   └── VacancyTest.php
└── Unit/
    ├── Models/
    └── Services/
```

## 🚀 Deployment

### Production Checklist

-   [ ] Set `APP_ENV=production`
-   [ ] Set `APP_DEBUG=false`
-   [ ] Configure proper database credentials
-   [ ] Set `APP_URL` to production domain
-   [ ] Configure mail settings
-   [ ] Run `php artisan config:cache`
-   [ ] Run `php artisan route:cache`
-   [ ] Run `php artisan view:cache`
-   [ ] Set proper file permissions
-   [ ] Configure SSL certificate

### Environment Variables for Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_smtp_user
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

### Deployment Commands

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Install npm dependencies
npm install --production

# Build assets
npm run build

# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed database (jika diperlukan)
php artisan db:seed --force

# Create storage link
php artisan storage:link

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 🤝 Kontribusi

### Cara Berkontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Coding Standards

-   Ikuti PSR-12 coding standard
-   Gunakan meaningful commit messages
-   Tulis test untuk fitur baru
-   Update dokumentasi jika diperlukan

### Development Setup

```bash
# Clone repository
git clone https://github.com/Brynnnn12/backend-job.git
cd backend-job

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Run tests
php artisan test

# Start development server
php artisan serve
```

## 📄 Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## 📞 Support

Jika Anda memiliki pertanyaan atau mengalami masalah, silakan:

1. Periksa [Issues](https://github.com/Brynnnn12/backend-job/issues) yang sudah ada
2. Buat Issue baru jika belum ada
3. Contact maintainer untuk support teknis

## 🙏 Acknowledgments

-   [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
-   [Laravel Sanctum](https://laravel.com/docs/sanctum) - API Authentication
-   [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission) - Role & Permission Management
-   [Laravel Pint](https://laravel.com/docs/pint) - Code Style Fixer

---

**Catatan**: Dokumentasi ini dibuat untuk versi Laravel 12.x. Pastikan untuk memeriksa kompatibilitas dengan versi Laravel yang Anda gunakan.

## 📋 Daftar Isi

-   [Fitur Utama](#-fitur-utama)
-   [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
-   [Persyaratan Sistem](#-persyaratan-sistem)
-   [Instalasi](#-instalasi)
-   [Konfigurasi](#-konfigurasi)
-   [Struktur Database](#-struktur-database)
-   [API Endpoints](#-api-endpoints)
-   [Authentication](#-authentication)
-   [Authorization](#-authorization)
-   [Penggunaan API](#-penggunaan-api)
-   [Testing](#-testing)
-   [Deployment](#-deployment)
-   [Kontribusi](#-kontribusi)
-   [Lisensi](#-lisensi)

## 🚀 Fitur Utama

### 👥 Manajemen Pengguna

-   Registrasi dan login pengguna
-   Verifikasi email
-   Reset password
-   Manajemen profil pengguna

### � Manajemen Perusahaan

-   CRUD perusahaan
-   Filter perusahaan aktif
-   Upload logo perusahaan
-   Validasi kepemilikan perusahaan (hanya recruiter)

### 💼 Manajemen Lowongan Kerja

-   CRUD lowongan kerja
-   Relasi dengan perusahaan
-   Filter lowongan berdasarkan perusahaan, lokasi, dll.
-   Status lowongan (aktif, tidak aktif)

### 🔐 Sistem Keamanan

-   Authentication dengan Laravel Sanctum
-   Role-based access control (RBAC)
-   Permission-based authorization
-   API rate limiting
-   Company ownership validation (recruiters only)

#### User Roles & Permissions

-   **Seeker**: Can view companies, apply for jobs
-   **Recruiter**: Can create/manage their own company, post jobs

#### Company Authorization Rules

-   Only users with `recruiter` role can create companies
-   Users can only have one company
-   Users can only update/delete their own company
-   All authenticated users can view companies

## 🛠️ Teknologi yang Digunakan

-   **Framework**: Laravel 12.x
-   **Database**: MySQL/PostgreSQL/SQLite
-   **Authentication**: Laravel Sanctum
-   **Authorization**: Spatie Laravel Permission
-   **API Documentation**: Laravel API Resource
-   **Testing**: PHPUnit & Pest
-   **Code Quality**: Laravel Pint

## 📋 Persyaratan Sistem

### Server Requirements

-   PHP >= 8.2
-   Composer
-   Node.js & NPM (untuk frontend)
-   Database Server (MySQL/PostgreSQL/SQLite)

### PHP Extensions

-   BCMath
-   Ctype
-   Fileinfo
-   JSON
-   Mbstring
-   OpenSSL
-   PDO
-   Tokenizer
-   XML

## 📦 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/Brynnnn12/backend-job.git
cd backend-job
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Environment Configuration

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi:

```env
APP_NAME="Backend Job"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=backend_job
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Database Setup

```bash
php artisan migrate
php artisan db:seed
```

### 6. Storage Link (untuk file uploads)

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## ⚙️ Konfigurasi

### Environment Variables

Berikut adalah environment variables penting yang perlu dikonfigurasi:

| Variable        | Description          | Default          |
| --------------- | -------------------- | ---------------- |
| `APP_NAME`      | Nama aplikasi        | Laravel          |
| `APP_ENV`       | Environment aplikasi | production       |
| `APP_DEBUG`     | Debug mode           | false            |
| `APP_URL`       | URL aplikasi         | http://localhost |
| `DB_CONNECTION` | Tipe database        | mysql            |
| `DB_HOST`       | Host database        | 127.0.0.1        |
| `DB_PORT`       | Port database        | 3306             |
| `DB_DATABASE`   | Nama database        | laravel          |
| `DB_USERNAME`   | Username database    | root             |
| `DB_PASSWORD`   | Password database    | -                |
| `MAIL_MAILER`   | Mail driver          | smtp             |
| `MAIL_HOST`     | SMTP host            | localhost        |
| `MAIL_PORT`     | SMTP port            | 587              |

### Permission Setup

Setelah menjalankan seeder, sistem akan membuat roles dan permissions berikut:

**Roles:**

-   `seeker`: Pencari kerja (default)
-   `recruiter`: Perekrut

**Permissions:**

-   `view users`
-   `create users`
-   `edit users`
-   `delete users`
-   `view companies`
-   `create companies`
-   `edit companies`
-   `delete companies`
-   `view vacancies`
-   `create vacancies`
-   `edit vacancies`
-   `delete vacancies`

## 🗄️ Struktur Database

### Tabel Utama

#### users

```sql
- id (primary key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### companies

```sql
- id (primary key)
- user_id (foreign key)
- name (string)
- address (string)
- sector (string, nullable)
- size (string, nullable)
- website (string, nullable)
- logo (string, nullable)
- about (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### vacancies

```sql
- id (primary key)
- company_id (foreign key)
- title (string)
- description (text)
- requirements (text, nullable)
- location (string)
- type (enum: full-time, part-time, contract, freelance)
- salary_min (decimal: 10,2, nullable)
- salary_max (decimal: 10,2, nullable)
- is_active (boolean, default: true)
- created_at (timestamp)
- updated_at (timestamp)
```

## 🔗 API Endpoints

### Authentication Endpoints

#### Register

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

#### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password"
}
```

#### Logout

```http
POST /api/auth/logout
Authorization: Bearer {token}
```

#### Get User Profile

```http
GET /api/auth/user
Authorization: Bearer {token}
```

### Company Endpoints

#### Get All Companies

```http
GET /api/companies
Authorization: Bearer {token}
```

**Query Parameters:**

-   `search` (string): Search by company name or sector
-   `sector` (string): Filter by sector
-   `size` (string): Filter by company size (1-10, 11-50, 51-100, 101-500, 501-1000, 1000+)
-   `per_page` (int): Items per page (default: 15)

#### Get Company by ID

```http
GET /api/companies/{id}
Authorization: Bearer {token}
```

#### Create Company

```http
POST /api/companies
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "PT Tech Solutions",
  "address": "Jl. Teknologi No. 123, Jakarta",
  "sector": "Technology",
  "size": "51-100",
  "website": "https://techsolutions.com",
  "logo": file,
  "about": "Leading technology company in Indonesia"
}
```

**Required Fields:** `name`, `address`
**Optional Fields:** `sector`, `size`, `website`, `logo`, `about`

#### Update Company

```http
PUT /api/companies/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "PT Tech Solutions Updated",
  "address": "Jl. Teknologi No. 456, Jakarta",
  "sector": "Information Technology",
  "size": "101-500",
  "website": "https://techsolutions.co.id",
  "logo": file,
  "about": "Leading technology company providing innovative solutions"
}
```

#### Delete Company

```http
DELETE /api/companies/{id}
Authorization: Bearer {token}
```

#### Get My Company

```http
GET /api/companies/my
Authorization: Bearer {token}
```

### Vacancy Endpoints

#### Get All Vacancies

```http
GET /api/vacancies
Authorization: Bearer {token}
```

**Query Parameters:**

-   `search` (string): Search by title or description
-   `location` (string): Filter by location
-   `type` (string): Filter by type (full-time, part-time, contract, freelance)
-   `company_id` (int): Filter by company
-   `per_page` (int): Items per page (default: 15)

#### Get Vacancy by ID

```http
GET /api/vacancies/{id}
Authorization: Bearer {token}
```

#### Create Vacancy

```http
POST /api/vacancies
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Software Engineer",
  "description": "Develop and maintain web applications",
  "requirements": "PHP, Laravel, MySQL experience",
  "location": "Jakarta",
  "type": "full-time",
  "salary_min": 5000000,
  "salary_max": 10000000
}
```

#### Update Vacancy

```http
PUT /api/vacancies/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Senior Software Engineer",
  "description": "Lead development of web applications",
  "requirements": "5+ years PHP, Laravel, MySQL experience",
  "location": "Jakarta",
  "type": "full-time",
  "salary_min": 8000000,
  "salary_max": 15000000,
  "is_active": true
}
```

#### Delete Vacancy

```http
DELETE /api/vacancies/{id}
Authorization: Bearer {token}
```

## 🔐 Authentication

Sistem menggunakan Laravel Sanctum untuk authentication. Berikut adalah flow authentication:

### 1. Registrasi

User mendaftar dengan mengirim data ke endpoint `/api/register`

### 2. Login

User login dengan email dan password, mendapatkan access token

### 3. Menggunakan API

Setiap request ke protected endpoint harus menyertakan header:

```
Authorization: Bearer {access_token}
```

### 4. Logout

User dapat logout untuk mencabut access token

## 🛡️ Authorization

Sistem menggunakan role-based access control dengan Spatie Laravel Permission.

### Default Roles:

-   **seeker**: Akses untuk melihat perusahaan dan melamar pekerjaan
-   **recruiter**: Akses untuk membuat/mengelola perusahaan dan posting pekerjaan

### Permissions:

-   `view users`, `create users`, `edit users`, `delete users`
-   `view companies`, `create companies`, `edit companies`, `delete companies`
-   `view vacancies`, `create vacancies`, `edit vacancies`, `delete vacancies`

## 📖 Penggunaan API

### Format Request/Response

#### Success Response

```json
{
    "status": "success",
    "message": "Operation successful",
    "data": {
        // response data
    }
}
```

#### Error Response

```json
{
    "status": "error",
    "message": "Error description",
    "errors": {
        // validation errors (jika ada)
    }
}
```

### HTTP Status Codes

-   `200`: OK - Request berhasil
-   `201`: Created - Resource berhasil dibuat
-   `400`: Bad Request - Request tidak valid
-   `401`: Unauthorized - Tidak terautentikasi
-   `403`: Forbidden - Tidak memiliki permission
-   `404`: Not Found - Resource tidak ditemukan
-   `422`: Unprocessable Entity - Validasi gagal
-   `500`: Internal Server Error - Error server

### File Upload

Untuk endpoint yang menerima file upload:

-   Gunakan `Content-Type: multipart/form-data`
-   File akan disimpan di `storage/app/public/`
-   URL file dapat diakses melalui `/storage/filename`

## 🧪 Testing

### Menjalankan Tests

```bash
# Jalankan semua tests
php artisan test

# Jalankan dengan coverage
php artisan test --coverage

# Jalankan specific test
php artisan test --filter TestName
```

### Test Structure

```
tests/
├── Feature/
│   ├── AuthTest.php
│   ├── CompanyTest.php
│   └── VacancyTest.php
└── Unit/
    ├── Models/
    └── Services/
```

## 🚀 Deployment

### Production Checklist

-   [ ] Set `APP_ENV=production`
-   [ ] Set `APP_DEBUG=false`
-   [ ] Configure proper database credentials
-   [ ] Set `APP_URL` to production domain
-   [ ] Configure mail settings
-   [ ] Run `php artisan config:cache`
-   [ ] Run `php artisan route:cache`
-   [ ] Run `php artisan view:cache`
-   [ ] Set proper file permissions
-   [ ] Configure SSL certificate

### Environment Variables for Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_smtp_user
MAIL_PASSWORD=your_smtp_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
```

### Deployment Commands

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Install npm dependencies
npm install --production

# Build assets
npm run build

# Cache configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force

# Seed database (jika diperlukan)
php artisan db:seed --force

# Create storage link
php artisan storage:link

# Set permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 🤝 Kontribusi

### Cara Berkontribusi

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Coding Standards

-   Ikuti PSR-12 coding standard
-   Gunakan meaningful commit messages
-   Tulis test untuk fitur baru
-   Update dokumentasi jika diperlukan

### Development Setup

```bash
# Clone repository
git clone https://github.com/Brynnnn12/backend-job.git
cd backend-job

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Run tests
php artisan test

# Start development server
php artisan serve
```

## 📄 Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## 📞 Support

Jika Anda memiliki pertanyaan atau mengalami masalah, silakan:

1. Periksa [Issues](https://github.com/Brynnnn12/backend-job/issues) yang sudah ada
2. Buat Issue baru jika belum ada
3. Contact maintainer untuk support teknis

## 🙏 Acknowledgments

-   [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
-   [Laravel Sanctum](https://laravel.com/docs/sanctum) - API Authentication
-   [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission) - Role & Permission Management
-   [Laravel Pint](https://laravel.com/docs/pint) - Code Style Fixer

---

**Catatan**: Dokumentasi ini dibuat untuk versi Laravel 12.x. Pastikan untuk memeriksa kompatibilitas dengan versi Laravel yang Anda gunakan.
