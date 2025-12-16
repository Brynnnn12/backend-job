# Sistem Booking Rumah Sakit - Laravel API

Sistem manajemen booking rumah sakit berbasis Laravel yang menyediakan API untuk mengelola rumah sakit, dokter, spesialis, dan transaksi booking.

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

### 🏥 Manajemen Rumah Sakit

-   CRUD rumah sakit
-   Filter rumah sakit aktif
-   Upload foto rumah sakit

### 👨‍⚕️ Manajemen Dokter

-   CRUD dokter
-   Relasi dengan rumah sakit dan spesialis
-   Filter dokter berdasarkan rumah sakit/spesialis
-   Upload foto dokter

### 🔬 Manajemen Spesialis

-   CRUD spesialis medis
-   Pengaturan harga konsultasi
-   Upload foto spesialis

### 📅 Sistem Booking

-   Booking konsultasi dokter
-   Manajemen status booking (pending, confirmed, completed, cancelled)
-   Riwayat booking per pengguna
-   Riwayat booking per dokter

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
git clone https://github.com/username/hospital-booking-system.git
cd hospital-booking-system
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
APP_NAME="Sistem Booking Rumah Sakit"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_booking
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

-   `admin`: Administrator sistem
-   `doctor`: Dokter
-   `patient`: Pasien (default)

**Permissions:**

-   `view users`
-   `create users`
-   `edit users`
-   `delete users`
-   `view hospitals`
-   `create hospitals`
-   `edit hospitals`
-   `delete hospitals`
-   `view doctors`
-   `create doctors`
-   `edit doctors`
-   `delete doctors`
-   `view specialists`
-   `create specialists`
-   `edit specialists`
-   `delete specialists`
-   `view bookings`
-   `create bookings`
-   `edit bookings`
-   `delete bookings`

## 🗄️ Struktur Database

### Tabel Utama

#### users

```sql
- id (primary key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- phone (string, nullable)
- gender (enum: male, female, nullable)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### hospitals

```sql
- id (primary key)
- name (string)
- photo (string, nullable)
- about (text, nullable)
- address (string)
- city (string)
- post_code (string, nullable)
- phone (string, nullable)
- is_active (boolean, default: true)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

#### specialists

```sql
- id (primary key)
- name (string)
- photo (string, nullable)
- about (text, nullable)
- price (decimal: 10,2)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

#### doctors

```sql
- id (primary key)
- name (string)
- photo (string, nullable)
- about (text, nullable)
- yoe (integer, nullable) -- Years of Experience
- specialist_id (foreign key)
- hospital_id (foreign key)
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

#### hospital_specialists

```sql
- id (primary key)
- hospital_id (foreign key)
- specialist_id (foreign key)
- created_at (timestamp)
- updated_at (timestamp)
```

#### booking_transactions

```sql
- id (primary key)
- user_id (foreign key)
- doctor_id (foreign key)
- status (enum: pending, confirmed, completed, cancelled)
- started_at (date)
- time_at (string)
- sub_total (decimal: 10,2)
- tax_total (decimal: 10,2)
- grand_total (decimal: 10,2)
- proof (string, nullable) -- bukti pembayaran
- created_at (timestamp)
- updated_at (timestamp)
- deleted_at (timestamp, nullable)
```

## 🔗 API Endpoints

### Authentication Endpoints

#### Register

```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password",
  "password_confirmation": "password",
  "phone": "08123456789",
  "gender": "male"
}
```

#### Login

```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password"
}
```

#### Logout

```http
POST /api/logout
Authorization: Bearer {token}
```

#### Get User Profile

```http
GET /api/user
Authorization: Bearer {token}
```

### Company Endpoints

#### Get All Companies

```http
GET /api/v1/companies
Authorization: Bearer {token}
```

**Query Parameters:**

-   `search` (string): Search by company name or sector
-   `sector` (string): Filter by sector
-   `size` (string): Filter by company size (1-10, 11-50, 51-100, 101-500, 501-1000, 1000+)
-   `complete_only` (boolean): Show only companies with complete profiles
-   `per_page` (int): Items per page (default: 15)

#### Get Company by ID

```http
GET /api/v1/companies/{id}
Authorization: Bearer {token}
```

#### Create Company

```http
POST /api/v1/companies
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
PUT /api/v1/companies/{id}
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
DELETE /api/v1/companies/{id}
Authorization: Bearer {token}
```

#### Get My Company

```http
GET /api/v1/my-company
Authorization: Bearer {token}
```

### Hospital Endpoints

#### Get All Hospitals

```http
GET /api/hospitals
Authorization: Bearer {token}
```

#### Get Active Hospitals

```http
GET /api/hospitals/active
Authorization: Bearer {token}
```

#### Get Hospital by ID

```http
GET /api/hospitals/{id}
Authorization: Bearer {token}
```

#### Create Hospital

```http
POST /api/hospitals
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "RS Harapan Kita",
  "about": "Rumah sakit terkemuka",
  "address": "Jl. Sudirman No. 1",
  "city": "Jakarta",
  "post_code": "12345",
  "phone": "021-1234567",
  "photo": file
}
```

#### Update Hospital

```http
PUT /api/hospitals/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "RS Harapan Kita Updated",
  "about": "Rumah sakit terkemuka di Jakarta",
  "address": "Jl. Sudirman No. 1",
  "city": "Jakarta",
  "post_code": "12345",
  "phone": "021-1234567",
  "photo": file
}
```

#### Delete Hospital

```http
DELETE /api/hospitals/{id}
Authorization: Bearer {token}
```

### Doctor Endpoints

#### Get All Doctors

```http
GET /api/doctors
Authorization: Bearer {token}
```

#### Get Doctors by Hospital

```http
GET /api/doctors/hospital/{hospitalId}
Authorization: Bearer {token}
```

#### Get Doctors by Specialist

```http
GET /api/doctors/specialist/{specialistId}
Authorization: Bearer {token}
```

#### Get Doctor by ID

```http
GET /api/doctors/{id}
Authorization: Bearer {token}
```

#### Create Doctor

```http
POST /api/doctors
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "Dr. Ahmad Santoso",
  "about": "Dokter spesialis jantung",
  "yoe": 10,
  "specialist_id": 1,
  "hospital_id": 1,
  "photo": file
}
```

#### Update Doctor

```http
PUT /api/doctors/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "Dr. Ahmad Santoso, Sp.JP",
  "about": "Dokter spesialis jantung dengan pengalaman 10 tahun",
  "yoe": 10,
  "specialist_id": 1,
  "hospital_id": 1,
  "photo": file
}
```

#### Delete Doctor

```http
DELETE /api/doctors/{id}
Authorization: Bearer {token}
```

### Specialist Endpoints

#### Get All Specialists

```http
GET /api/specialists
Authorization: Bearer {token}
```

#### Get Specialist by ID

```http
GET /api/specialists/{id}
Authorization: Bearer {token}
```

#### Create Specialist

```http
POST /api/specialists
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "Spesialis Jantung",
  "about": "Spesialis penyakit jantung dan pembuluh darah",
  "price": 150000,
  "photo": file
}
```

#### Update Specialist

```http
PUT /api/specialists/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "name": "Spesialis Kardiovaskular",
  "about": "Spesialis penyakit jantung dan pembuluh darah",
  "price": 175000,
  "photo": file
}
```

#### Delete Specialist

```http
DELETE /api/specialists/{id}
Authorization: Bearer {token}
```

### Booking Transaction Endpoints

#### Get All Booking Transactions

```http
GET /api/booking-transactions
Authorization: Bearer {token}
```

#### Get User's Booking Transactions

```http
GET /api/booking-transactions/user
Authorization: Bearer {token}
```

#### Get Specific User's Booking Transaction

```http
GET /api/booking-transactions/user/{bookingId}
Authorization: Bearer {token}
```

#### Get Booking Transaction by ID

```http
GET /api/booking-transactions/{id}
Authorization: Bearer {token}
```

#### Create Booking Transaction

```http
POST /api/booking-transactions
Authorization: Bearer {token}
Content-Type: application/json

{
  "doctor_id": 1,
  "started_at": "2025-12-15",
  "time_at": "14:00"
}
```

#### Update Booking Status

```http
PATCH /api/booking-transactions/{id}/status
Authorization: Bearer {token}
Content-Type: application/json

{
  "status": "confirmed"
}
```

#### Delete Booking Transaction

```http
DELETE /api/booking-transactions/{id}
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

-   **admin**: Akses penuh ke semua fitur
-   **doctor**: Akses terbatas untuk fitur dokter
-   **patient**: Akses terbatas untuk booking dan profil

### Permissions:

-   `view users`, `create users`, `edit users`, `delete users`
-   `view hospitals`, `create hospitals`, `edit hospitals`, `delete hospitals`
-   `view doctors`, `create doctors`, `edit doctors`, `delete doctors`
-   `view specialists`, `create specialists`, `edit specialists`, `delete specialists`
-   `view bookings`, `create bookings`, `edit bookings`, `delete bookings`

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
│   ├── HospitalTest.php
│   ├── DoctorTest.php
│   ├── SpecialistTest.php
│   └── BookingTest.php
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
git clone https://github.com/username/hospital-booking-system.git
cd hospital-booking-system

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

1. Periksa [Issues](https://github.com/username/hospital-booking-system/issues) yang sudah ada
2. Buat Issue baru jika belum ada
3. Contact maintainer untuk support teknis

## 🙏 Acknowledgments

-   [Laravel](https://laravel.com/) - The PHP Framework for Web Artisans
-   [Laravel Sanctum](https://laravel.com/docs/sanctum) - API Authentication
-   [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission) - Role & Permission Management
-   [Laravel Pint](https://laravel.com/docs/pint) - Code Style Fixer

---

**Catatan**: Dokumentasi ini dibuat untuk versi Laravel 12.x. Pastikan untuk memeriksa kompatibilitas dengan versi Laravel yang Anda gunakan.
