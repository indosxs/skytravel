# SKYTRAVEL - LARAVEL TICKET RESERVATION SYSTEM
# ✈️ SkyTravel - Laravel Ticket Reservation System

**SkyTravel** adalah platform reservasi tiket penerbangan *enterprise-grade* yang dibangun menggunakan arsitektur *monolith* modular dengan kerangka kerja **Laravel**. Sistem ini dirancang dengan fokus pada performa tinggi, integritas data, dan pengalaman pengguna memukau bergaya antarmuka SaaS modern.

##  Highlight & Fitur Utama

### 🚀 Core Engine & Architecture
*   **Modern Tech Stack:** Dibangun di atas **Laravel (PHP 8.2+)** untuk *backend* yang tangguh dan **Tailwind CSS + Alpine.js** untuk antarmuka *frontend* yang dinamis dan responsif.
*   **Modular Monolith Design:** Kode menstrukturkan pemisahan logika yang jelas menggunakan implementasi pola arsitektur MVC (Model-View-Controller) tingkat lanjut.
*   **Data Integrity & State Management:** Menggunakan **PHP 8.1+ Enums** (contoh: `TransactionStatus`) untuk manajemen transisi status yang kuat dan pemrosesan yang dipastikan tipe datanya *(type-safe)*.

###  Enterprise-Grade Transaction 
*   **ACID-Compliant Booking Engine:** Sistem pemesanan dirancang untuk menghindari *overselling* tiket menggunakan antrean pemrosesan transaksi yang aman pada level basis data.
*   **Automated E-Ticket Generation:** Dukungan *server-side rendering* untuk secara otomatis mencetak hasil pemesanan (E-Ticket) pengguna menjadi dokumen berformat **PDF**.

### Security & Administration
*   **Role-Based Access Control (RBAC):** Portal otentikasi aman yang secara ketat memisahkan akses pengguna (*customer*) dan wewenang **SkyAdmin** (*administrator*).
*   **Comprehensive SkyAdmin Panel:** Dasbor manajerial yang memudahkan admin mengontrol CRUD (Create, Read, Update, Delete) entitas pengguna, maskapai, mengatur diskon, hingga laporan transaksi komprehensif. Pengelolaan data aman didukung oleh fitur *Soft Deletes*.

###  Premium User Experience (UX/UI)
*   **Dark-Mode First & Glassmorphism:** Menghadirkan antarmuka berbasis desain premium ala layanan *cloud* Linear/Vercel dengan sentuhan warna interaktif, gradien halus, animasi mikro responsif, serta *floating dock* modern. 

---
**Versi:** 1.0.0


## 1. Fitur Utama Backend

Sistem pemesanan tiket penerbangan SkyTravel dibangun menggunakan pendekatan *modular monolith* yang mengutamakan performa, integritas data, dan keamanan transaksi. Berikut adalah rancang bangun logika bisnis utama:

1. **Sistem Role-Based Access Control (RBAC)**
   - Autentikasi dan otorisasi menggunakan manajemen *Guard* bawaan Laravel.
   - Hak akses dipisahkan secara hierarkis:
     - **Admin**: Memiliki kendali penuh (CRUD) terhadap seluruh entitas master (Jadwal, Pengguna, Opsi/Add-ons) dan pengawasan transaksi global (Void, Approve, Refund).
     - **Customer (Authenticated User)**: Mengelola riwayat pemesanan pribadi, mengunduh tiket PDF, dan mempercepat proses *checkout* berkat relasi data diri.
     - **Guest (Unauthenticated User)**: Diizinkan melakukan pemesanan instan tanpa perlu mendaftar. Data mereka dibinding pada level tiket (Tabel *Reservations*).

2. **Pessimistic Locking & Pencegahan Deadlock Kesediaan Kursi**
   - Transaksi rentan seperti pemilihan kursi diamankan dengan isolasi Database DB Transaction (`DB::transaction()`).
   - Menerapkan fungsi `lockForUpdate()` (Pessimistic Locking) dari sisi Eloquent ORM. Mekanisme ini menahan baris data (Row-Level Lock) milik *Schedule* dan *Passenger* secara spesifik hingga proses insersi selesai. Hal ini sepenuhnya menghilangkan *Race Condition* atau *Double-Booking* pada kursi pesawat meskipun ratusan pembeli melakukan *checkout* pada piksel waktu yang sama.

3. **Status Transaksi Berbasis PHP Unit Enum 8.1+**
   - Menggunakan fitur native PHP 8.1 Enum (`TransactionStatus::class`) sebagai standar tunggal logika transisi status pesanan (`PENDING`, `SUCCESS`, `CANCELLED`, `EXPIRED`).
   - Eloquent Model Casting secara otomatis menerjemahkan Enum ke representasi String di tabel DB, memastikan sistem terhindar dari skenario "Data Kotor" atau inkonsistensi string akibat kesalahan ketik (typo).

4. **Penghasil Dokumen E-Ticket & QR Code (Native File I/O & PDF Generation)**
   - Mendayagunakan modul `barryvdh/laravel-dompdf` (Wrapper Rendering HTML to PDF) dan `simplesoftwareio/simple-qrcode`.
   - Proses generasi dijalankan pada level Controller dan langsung memicu *streaming file download* di memori klien tanpa harus menampung artefak statis secara permanen di storage server (*on-the-fly execution*).
   - QR Code menyimpan data kriptografis URL route validasi yang hanya bisa dilewati oleh otoritas Bandara/Admin.

5. **Trash Management & Audit Trail**
   - Memanfaatkan trailt `SoftDeletes` pada seluruh Model Utama (*Reservation*, *Schedule*, *User*). Eksekusi hapus di Admin Dashboard menginjeksi kolom `deleted_at` tanpa secara destruktif me-wipe data dari disk/SQL.
   - Mengizinkan fitur *Recycle Bin* bagi Admin: kapabilitas *Restore* dan *Force Delete*.

---

## 2. Matriks Hak Akses Role (RBAC)

Pemetaan akses berdasarkan modul dan peran autentikasi dalam skenario sistem.

| Modul / Fitur | Guest | Customer | Admin | Keterangan / Endpoint |
|---|---|---|---|---|
| **Cari & Lihat Jadwal** | Terbuka | Terbuka | Terbuka | `GET /` & `GET /schedules` |
| **Pilih Kursi & Pesan Tiket** | Terbuka | Terbuka | Terbuka | `GET /reservation/create` |
| **Checkout & Pembayaran** | Terbuka | Terbuka | Terbuka | `POST /reservation` |
| **Riwayat Pesanan Pribadi** | Tertutup | Terbuka | Tertutup | `GET /user/tickets` (Terisolasi per `user_id`) |
| **Download E-Ticket PDF** | Berbatas*| Terbuka | Terbuka | Hanya dari layar "Success" via Session bagi Guest |
| **Manajemen Jadwal/Flight**| Tertutup | Tertutup | Terbuka | `RESOURCE /admin/schedules` |
| **Manajemen Transaksi (All)** | Tertutup | Tertutup | Terbuka | `RESOURCE /admin/transactions` |
| **Manajemen Pengguna** | Tertutup | Tertutup | Terbuka | `RESOURCE /admin/users` |
| **Sistem Trash (Recycle Bin)**| Tertutup | Tertutup | Terbuka | `GET /admin/schedules/trash` |

---

## 3. Tech Stack & Library

| Komponen | Teknologi |
|---|---|
| **Framework Backend Core** | Laravel 13 (PHP 8.2+) |
| **Sistem Basis Data** | MySQL 8.0+ / MariaDB / PostgreSQL (agnostik) |
| **Frontend Adapter & Layouting** | Laravel Blade Templating Engine |
| **UI/CSS Framework** | Tailwind CSS v3 (JIT Compiler mode) |
| **Reaktif Javascript & API Poller**| Alpine.js (State Engine untuk visualisasi kursi pesawat) |
| **Model Role Management (RBAC)** | Laravel Auth Framework & Custom Middleware Gate / Policy |
| **PDF Generation Engine** | barryvdh/laravel-dompdf (Integrasi native DOMPDF) |
| **QR Code Generator** | simplesoftwareio/simple-qrcode |
| **Code Style & Analytics** | PHP_CodeSniffer / Laravel Pint (Standar PSR-12) |

---

## 4. Struktur Database (ASCII ERD Tree)

Skema relasional utama yang menopang arsitektur aplikasi (tanpa tabel bawaan standar seperti migrations/failed_jobs):

```text
[users] 
├── id (PK) 
├── name 
├── email 
├── password 
├── role ('admin', 'customer')
└── timestamps / softDeletes
  │
  └── (1:N) ──> [reservations] 
                ├── id (PK) 
                ├── user_id (FK, Nullable) ──────> (Terkait ke 'users.id' hanya jika member)
                ├── schedule_id (FK) ────────────> (Terkait ke 'schedules.id')
                ├── booking_code (String Unik)
                ├── customer_name
                ├── customer_email
                ├── customer_phone
                ├── total_passengers
                ├── total_price
                ├── status (Enum TransactionStatus)
                └── timestamps / softDeletes
                  │
                  ├── (1:N) ──> [passengers] 
                  │             ├── id (PK) 
                  │             ├── reservation_id (FK) ─> (Terkait ke 'reservations.id')
                  │             ├── name 
                  │             ├── identity_type ('KTP', 'Passport')
                  │             ├── identity_number
                  │             ├── seat_number (String, misal: '1A')
                  │             └── ticket_number
                  │
                  └── (1:N) ──> [reservation_details] (Opsional: Addons Pesanan)
                                ├── id (PK) 
                                ├── reservation_id (FK) ─> (Terkait ke 'reservations.id')
                                ├── option_id (FK) ──────> (Terkait ke 'options.id')
                                ├── price
                                └── quantity

[schedules] (Entitas Master Jadwal Penerbangan)
├── id (PK) 
├── flight_number (String)
├── origin
├── destination
├── departure_time (DateTime)
├── arrival_time (DateTime)
├── price (Decimal)
└── timestamps / softDeletes
  │
  └── (1:N) ──> [reservations] 

[options] (Entitas Tambahan: Makanan, Bagasi Ekstra)
├── id (PK) 
├── category ('meal', 'baggage', 'entertainment')
├── name
├── description
└── price (Decimal)
  │
  └── (1:N) ──> [reservation_details]
```

---

## 5. Akun Demo Bawaan (Seeder)

Anda dapat menggunakan akun bawaan yang digenerate oleh `DatabaseSeeder` untuk menguji level otoritas dalam aplikasi.

| Hak Akses / Role | Alamat Email | Kata Sandi (Password) |
|---|---|---|
| **Administrator (Admin)** | admin@skytravel.com | `password` |
| **Customer (User Default)** | user@skytravel.com | `password` |

---

## 6. Panduan Instalasi & Menjalankan Project

Di bawah adalah panduan langkah demi langkah penggunaan CLI/Terminal untuk mendeploy skema *development* secara lokal.

1. **Persiapan (Clone Repository)**
```bash
git clone https://github.com/repository-anda/sky-travel.git
cd sky-travel
```

2. **Instalasi Framework dan Vendor Dependencies PHP**
```bash
composer install
```

3. **Duplikasi dan Konfigurasi Environment File**
```bash
cp .env.example .env
```
*(Buka File .env pada Code Editor Anda, dan atur bagian kredensial `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` dengan konfigurasi MySQL Host anda.)*

4. **Menerbitkan Application Crypto Key**
```bash
php artisan key:generate
```

5. **Migrasi Tabel & Eksekusi Database Seeder**
```bash
# Perintah ini akan membangun kerangka ERD dan mengisi akun beserta data penerbangan dummy
php artisan migrate --seed
```

6. **Instalasi Node Modules & Pembuatan Asset Frontend (Tailwind CLI)**
```bash
npm install
npm run build
```
*(Apabila pada mode pengembangan, disarankan menjalankan `npm run dev` pada terminal terpisah untuk Hot Module Replacement/Pemantauan File Tailwind otomatis).*

7. **Menjalankan Development Server**
```bash
php artisan serve
```
*(Akses aplikasi SkyTravel melalui browser pada http://localhost:8000)*

---

## 7. Ringkasan Route & Endpoint

Seluruh rute sistem telah dikelompokkan dan dilindungi dengan *Middleware Framework*.

### Lingkup Akses: Public & Guest User
(Tidak memerlukan Autentikasi / Sesi)
- `GET /` : Menampilkan beranda dan mesin pencarian jadwal (Landing Page).
- `GET /reservation/create` : Halaman GUI visual peta kursi dan pemilihan add-ons.
- `GET /api/seats/booked/{schedule}` : Endpoint AJAX Polling (XHR) pengecekan ketersediaan kursi secara realtime.
- `POST /reservation/confirm` : Submisi Pre-Checkout data manifesto penumpang.
- `POST /reservation/store` : Prosessing Final Data, Eksekusi Pessimistic Locking Constraint, dan Injeksi Basis Data.
- `GET /reservation/success/{id}` : Layar ringkasan akhir setelah order di-submit beserta penayangan QR.
- `GET /reservation/ticket/{passenger_id}/download` : Rute eksekusi DOMPDF Engine menggerakan download E-Ticket PDF dari pihak user publik.

### Lingkup Akses: Customer (Authenticated)
(Memerlukan Login: `middleware -> ['auth', 'role:customer']`)
- `GET /dashboard` : Dasboard perangkum total pesanan.
- `GET /user/transactions` : Indeks histori Order personal sepanjang masa yang dikunci spesifik kepada JWT Payload/Session yang sedang login.

### Lingkup Akses: Administrator
(Memerlukan Otorisasi Utama: `middleware -> ['auth', 'role:admin']`)
- `GET /admin` : Dashboard analitik dan *Key Performance Indicator* (Pendapatan total, total flight, tiket yang sukses).
- `RESOURCE /admin/schedules` : (Semua Route standard CRUD HTTP resource: Index, Create, Store, Edit, Update, Destroy).
- `PATCH /admin/schedules/{id}/restore` : Recovery baris yang dikenai *Soft Deletes*.
- `RESOURCE /admin/transactions` : Sentral pemantauan seluruh transaksi masuk dan proses void massal.
- `RESOURCE /admin/users` : Kendali dan Manajemen akun pelanggan hingga status pemblokiran.
- `GET /admin/tickets/verify/{ticket_number}` : Rute privat dimana kamera admin di-scan untuk validasi keaslian E-Ticket saat _boarding_.
