# SKYTRAVEL - LARAVEL TICKET RESERVATION SYSTEM
#  SkyTravel - Laravel Ticket Reservation System

**SkyTravel** adalah platform reservasi tiket penerbangan *enterprise-grade* yang dibangun menggunakan arsitektur *monolith* modular dengan kerangka kerja **Laravel**. Sistem ini dirancang dengan fokus pada performa tinggi, integritas data, dan pengalaman pengguna memukau bergaya antarmuka SaaS modern.

##  Highlight & Fitur Utama

###  Core Engine & Architecture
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
git clone https://github.com/repository-anda/skytravel.git
cd skytravel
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


## 8. Diagram Sistem (System Diagrams)

Bagian ini memuat pemodelan visual arsitektur, aliran data, dan interaksi pengguna pada sistem reservasi tiket **SkyTravel**.

---

### 8.1. Use Case Diagram

Use Case Diagram menggambarkan interaksi antara pengguna (*actor*) dengan fungsi-fungsi utama yang ada di dalam sistem.

![Use Case Diagram SkyTravel]
<img width="8192" height="2266" alt="UML-2026-08-28-182408" src="https://github.com/user-attachments/assets/b1215e38-fbae-4f79-bc97-7a39c5648184" />
<img width="2772" height="8192" alt="UML-2026-08-28-182306" src="https://github.com/user-attachments/assets/af3f5c34-0b44-4b99-82a2-8f43042a6d7c" />





#### Aktor & Hak Akses
| Aktor | Deskripsi & Batas Wewenang |
|---|---|
| **Guest** | Pengguna anonim. Dapat mencari jadwal penerbangan, memilih kursi visual, mengisi manifesto penumpang, *checkout*, serta mengunduh E-Ticket via sesi. |
| **Customer** | Pengguna terdaftar. Memiliki seluruh akses Guest ditambah fitur Login/Register dan riwayat pemesanan tiket pribadi. |
| **Admin** | Pengelola sistem (*SkyAdmin*). Memiliki akses penuh terhadap CRUD jadwal penerbangan, manajemen transaksi, *soft delete recovery*, dan pemindaian QR Code saat *boarding*. |

---

### 8.2. Data Flow Diagram (DFD)

Data Flow Diagram menjelaskan bagaimana data mengalir di dalam sistem, mulai dari masukan (*input*), proses pengolahan, hingga penyimpanan pada basis data (*data store*).

#### A. DFD Level 0 (Context Diagram)
<img width="6515" height="2874" alt="UML-2026-08-29-025820" src="https://github.com/user-attachments/assets/779ff209-0abc-42e2-8cb6-4372de2b87d6" />


Diagram Konteks memperlihatkan batas sistem SkyTravel secara umum beserta entitas luar yang berinteraksi darinya.

![DFD Level 0 Context Diagram] 


#### B. DFD Level 1

DFD Level 1 memecah alur bisnis utama menjadi sub-proses terperinci dan menunjukkan relasi langsung ke tabel *database*.

![DFD Level 1 Diagram]

#### Pemetaan Data Store (Tabel Database)
*   **`d1_users`**: Penyimpanan data akun pengguna, kredensial, dan peranan (*role*).
*   **`d2_schedules`**: Penyimpanan data master jadwal penerbangan, maskapai, rute, dan harga.
*   **`d3_reservations`**: Penyimpanan transaksi utama, kode pemesanan, dan status transaksi (`TransactionStatus`).
*   **`d4_passengers`**: Penyimpanan rincian manifesto penumpang, nomor identitas (KTP/Paspor), dan pemetaan kursi (`seat_number`).
*   **`d5_options`**: Penyimpanan data layanan tambahan (*add-ons*) seperti makanan dan ekstra bagasi.

---

### 8.3. Activity Diagram

Activity Diagram menggambarkan alur kerja (*workflow*) langkah demi langkah pada proses bisnis utama di dalam aplikasi.
<img width="5725" height="7943" alt="UML-2026-08-29-034957" src="https://github.com/user-attachments/assets/de9fbd4d-c1b9-4217-a39a-d40490e2c41d" />


#### Alur Kerja (Workflow):
1. **Pencarian & Pemilihan**: Penumpang memasukkan kriteria pencarian, memilih penerbangan, mengisi data penumpang, lalu memilih nomor kursi dan mengajukan reservasi[cite: 1, 7].
2. **Pencegahan Double-Booking & Penguncian Kursi**: 
   * Sistem memeriksa ketersediaan kursi di basis data[cite: 1, 7].
   * Jika **Kursi Tidak Tersedia**, status pemesanan diubah menjadi `Cancelled`, kunci kursi dibuka (*unlock*), dan proses dibatalkan[cite: 1, 7].
   * Jika **Kursi Tersedia**, sistem menyimpan status pemesanan sebagai `Pending`, mengunci kursi (*lock*), lalu menggenerasi *payment token* dan menampilkan tagihan[cite: 1, 7].
3. **Pembayaran**: Penumpang melakukan transfer pembayaran[cite: 1, 7].
4. **Verifikasi Webhook**:
   * *Payment Gateway* melakukan verifikasi pembayaran[cite: 1, 7].
   * **Jika Gagal/Expired**: *Payment Gateway* mengirimkan *webhook callback* `Failed/Expired`, lalu sistem memperbarui status menjadi `Cancelled` dan meng-unlock kursi[cite: 1, 7].
   * **Jika Valid/Sukses**: *Payment Gateway* mengirimkan *webhook callback* `Success`, sistem memperbarui status transaksi menjadi `Paid`, menggenerasi berkas E-Ticket PDF, dan penumpang dapat mengunduhnya[cite: 1, 7].

---

### 8.4. Sequence Diagram (Proses Booking & Webhook Pembayaran)

Sequence Diagram memperlihatkan urutan pertukaran pesan antar komponen teknis (*Frontend*, *BookingController*, *Database*, dan *Payment Gateway*) secara kronologis[cite: 10].

![Sequence Diagram SkyTravel]
<img width="8192" height="4029" alt="UML-2026-08-29-033923" src="https://github.com/user-attachments/assets/a8174819-021a-43f4-8d44-3e68e171e668" />




#### Tahapan Interaksi Komponen:
1. **Pilihan User**: Penumpang memilih jadwal penerbangan dan kursi melalui *Frontend (Blade/Inertia)*[cite: 10].
2. **Submisi Pesanan**: *Frontend* mengirimkan HTTP POST `/booking` berisi data pesanan dan kursi ke `BookingController`[cite: 10].
3. **Simpan Pesanan**: `BookingController` melakukan `INSERT` data ke tabel `bookings` & `passengers` dengan status awal `Pending` pada database PostgreSQL[cite: 10].
4. **Respon Database**: PostgreSQL mengembalikan `Booking ID` ke controller[cite: 10].
5. **Request Payment Token**: `BookingController` memanggil API *Payment Gateway* untuk membuat transaksi dan meminta token pembayaran[cite: 10].
6. **Return Token**: *Payment Gateway* mengembalikan `Payment URL / Token`[cite: 10].
7. **Respon JSON**: `BookingController` mengirimkan respon JSON (*Token / Snap URL*) ke *Frontend*[cite: 10].
8. **Instruksi Pembayaran**: *Frontend* menampilkan *pop-up* instruksi pembayaran kepada Penumpang[cite: 10].
9. **Eksekusi Bayar**: Penumpang menyelesaikan pembayaran melalui kanal Virtual Account / QRIS[cite: 10].
10. **Webhook Notification**: *Payment Gateway* secara asinkron mengirimkan permintaan POST `/api/webhook/payment` (Callback) ke `BookingController`[cite: 10].
11. **Update Status Paid**: `BookingController` menjalankan perintah SQL `UPDATE bookings SET status = 'Paid'` ke database PostgreSQL[cite: 10].
12. **Konfirmasi DB**: Database mengembalikan status `Update Success`[cite: 10].
13. **HTTP Acknowledgement**: `BookingController` merespon *Payment Gateway* dengan `HTTP 200 OK` menandakan *webhook* sukses diterima dan diproses[cite: 10].



#### A. Alur Pemesanan Tiket & Pencegahan Double-Booking

Diagram ini menjelaskan alur pemilihan kursi realtime hingga proses penyimpanan data menggunakan mekanisme **Pessimistic Locking** (`lockForUpdate()`) di level *database* untuk mencegah *race condition*.


1. **Pencarian**: Pengguna memasukkan lokasi asal, tujuan, dan tanggal keberangkatan.
2. **Pemilihan Kursi**: Sistem menampilkan denah kursi pesawat secara dinamis via *AJAX Polling*.
3. **Penyimpanan Safe Transaction**: 
   * Backend menginisiasi `DB::transaction()`.
   * Melakukan penguncian baris jadwal (`lockForUpdate()`).
   * Mengirim respon *Rollback* jika kursi mendadak terisi oleh pemesan lain.
   * Melakukan *Commit* dan penerbitan kode reservasi jika kursi tersedia.

---

#### B. Alur Generasi E-Ticket PDF & QR Code

Diagram ini menjelaskan proses penerbitan dokumen E-Ticket secara instan (*on-the-fly*) tanpa membebani penyimpanan server.


1. Pengguna menekan tombol **Download E-Ticket**.
2. Sistem memverifikasi hak akses (Sesi/Auth).
3. Backend menyusun URL enkripsi dan menggenerasi **QR Code**.
4. Engine `barryvdh/laravel-dompdf` mereksplorasi file Blade HTML dan mengubahnya menjadi berkas **PDF**.
5. PDF dikirimkan langsung ke browser pengguna sebagai *file download stream*.

---

#### C. Alur Verifikasi Tiket & Boarding (Admin Panel)

Diagram ini menjelaskan alur validasi keaslian tiket di bandara oleh petugas SkyAdmin menggunakan pemindai QR Code.

1. Admin membuka fitur *Scan QR Code* pada antarmuka SkyAdmin.
2. Kamera memindai kode QR yang tertera pada E-Ticket penumpang.
3. Sistem mendekripsi parameter URL dan mencocokkan nomor tiket ke basis data.
4. Tampilan sistem memberikan respon visual:
   * **Hijau (Valid)**: Tiket ditemukan, status transaksi `SUCCESS`, dan data penumpang cocok.
   * **Merah (Tidak Valid)**: Tiket palsu, tidak ditemukan, atau status transaksi di-`VOID`/`EXPIRED`.


---

---

## 📸 Tangkapan Layar Aplikasi (Preview UI)

Berikut adalah gambaran antarmuka dan alur visual dari sistem **SkyTravel**:

### A. Sisi Pengguna (Public & Customer)

#### 1. Beranda / Landing Page Utama (Hero Section)
![Landing Page Utama]
<img width="1920" height="933" alt="Screenshot (970)" src="https://github.com/user-attachments/assets/463acbc0-8a06-4ea7-9973-3dc851c664f4" />

(docs/screenshots/01-landing-page-main.png)

---

| 2. Pencarian & Filter Penerbangan | 3. Peta Pilih Kursi Visual (Alpine.js) |
|---|---|
| ![Pencarian Jadwal](docs/screenshots/02-flight-search.png) 
<img width="1920" height="928" alt="Screenshot (972)" src="https://github.com/user-attachments/assets/ea91027e-4e0d-43c4-a25c-76060ab8f795" />


| ![Seat Selection](docs/screenshots/03-seat-selection.png) |

<img width="1920" height="928" alt="Screenshot (972)" src="https://github.com/user-attachments/assets/ce746679-6de4-41aa-9d6b-7e73826d9766" />


| 4. Ringkasan & Form Pemesanan | 5. Hasil Generate E-Ticket PDF & QR |
|---|---|
| ![Checkout](docs/screenshots/04-checkout.png) 
<img width="1909" height="945" alt="2026-09-29_15-20" src="https://github.com/user-attachments/assets/3b45c935-b675-4d5f-83df-a740cecac316" />


| ![E-Ticket PDF](docs/screenshots/05-eticket-pdf.png) |

<img width="1920" height="912" alt="Screenshot (961)" src="https://github.com/user-attachments/assets/dbc9460f-5684-4606-9435-b99a035d8934" />


---

### B. Sisi Administrator (SkyAdmin Panel)

| 1. Admin Dashboard & Analitik |
|---|---|
| ![Admin Dashboard](docs/screenshots/06-admin-dashboard.png
<img width="1918" height="941" alt="2026-09-29_15-26_3" src="https://github.com/user-attachments/assets/de0e465e-c290-4224-9876-4e6b3e9e0156" />
<img width="1919" height="944" alt="2026-09-29_15-26_2" src="https://github.com/user-attachments/assets/d342939e-6163-40c2-be0d-b7c31856fb11" />
<img width="1915" height="949" alt="2026-09-29_15-26_1" src="https://github.com/user-attachments/assets/0d06fdfb-ffb8-489f-a1be-1b9574f9905d" />
<img width="1905" height="938" alt="2026-09-29_15-26" src="https://github.com/user-attachments/assets/eae8cd92-0fd2-4fe1-95a7-0c784806b68b" />
<img width="1905" height="935" alt="2026-09-29_15-25_1" src="https://github.com/user-attachments/assets/ec16ff66-c970-4505-8aa3-71297b0d9c8b" />
<img width="1917" height="941" alt="2026-09-29_15-25" src="https://github.com/user-attachments/assets/778dccc1-4706-4ed0-9a95-666c28e997a2" />
<img width="1919" height="939" alt="2026-09-29_15-24_1" src="https://github.com/user-attachments/assets/14e2dfe7-10e4-4b1c-9490-1200435893dc" />





---
