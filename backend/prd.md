# PRD — Sistem Manajemen Kos & Kontrakan

<aside>
📋

**Product Requirements Document (PRD)**

Proyek: **Sistem Manajemen Kos & Kontrakan**

Stack: **Laravel 13 + PHP 8.3** (Admin Dashboard) • **React** (Landing Page Client-Side)

Versi: 1.0 • Status: Draft

</aside>

## 1. Ringkasan Proyek

**Sistem Manajemen Kos & Kontrakan** adalah aplikasi pengelolaan properti sewa (kos/kontrakan) yang membantu pemilik mengelola kamar, penyewa, kontrak, dan pembayaran sewa bulanan secara terpusat.

Aplikasi terdiri dari **dua sisi**:

- **Admin/Owner Dashboard** (Laravel 13) — panel internal untuk pemilik & staf mengelola seluruh operasional properti.
- **Landing Page Publik** (React) — halaman publik untuk calon penyewa yang menampilkan **ketersediaan kamar kosong secara real-time**, lengkap dengan foto, fasilitas, harga, dan form pengajuan sewa.

## 2. Tujuan & Sasaran

| Tujuan | Indikator Keberhasilan |
| --- | --- |
| Sentralisasi data kamar, penyewa, dan kontrak | 100% data dikelola di satu sistem |
| Otomasi penagihan & pengingat jatuh tempo | Invoice & reminder terkirim otomatis tiap bulan |
| Transparansi keuangan | Laporan pemasukan/pengeluaran bisa diekspor (PDF/Excel) |
| Mempermudah calon penyewa menemukan kamar | Kamar kosong tampil real-time di landing page |
| Mengurangi tunggakan pembayaran | Penurunan jumlah kontrak berstatus *overdue* |

## 3. Target Pengguna (User Roles)

| Role | Akses | Deskripsi |
| --- | --- | --- |
| **Owner** | Penuh | Pemilik properti. Akses ke semua fitur termasuk laporan keuangan & pengaturan. |
| **Admin/Staff** | Operasional | Mengelola kamar, penyewa, kontrak, & pembayaran. Tanpa akses pengaturan sensitif. |
| **Calon Penyewa** | Publik | Melihat kamar kosong & mengajukan sewa via landing page (tanpa login). |

---

# BAGIAN A — Admin/Owner Dashboard (Laravel 13)

## A.1. Arsitektur & Tech Stack

- **Framework:** Laravel 13, PHP 8.3
- **Frontend Admin:** Livewire 4 + Flux UI (sesuai preferensi stack kamu)
- **Auth:** Laravel Fortify (login/2FA) + Sanctum (API token untuk React)
- **RBAC:** Custom `role` middleware (owner, admin)
- **Database:** MySQL local (nama database: `db_kost`)
- **PDF:** DomPDF (invoice & laporan)
- **Queue & Scheduler:** Laravel Scheduler + Queue (untuk reminder & invoice otomatis)
- **Storage:** Local/S3 untuk foto kamar
- **API:** REST API (dikonsumsi React landing page)

## A.2. Fitur Utama

### A.2.1. Dashboard Overview

- Kartu statistik: total kamar, kamar terisi, kamar kosong, kamar maintenance
- **Occupancy rate** (% hunian)
- Pendapatan bulan ini vs bulan lalu
- Jumlah kontrak *overdue* (tunggakan)
- Grafik pendapatan 12 bulan terakhir
- Daftar jatuh tempo terdekat (7 hari ke depan)
- Aktivitas terbaru (kontrak baru, pembayaran masuk)

### A.2.2. Manajemen Kamar (Rooms)

- CRUD kamar (`rental_rooms`)
- Upload **multiple foto** per kamar (galeri)
- Status kamar: `available` / `occupied` / `maintenance`
- Filter & pencarian: tipe, lantai, harga, status
- Pengelolaan fasilitas (relasi ke tabel `facilities`)
- Penanda kamar unggulan (featured) untuk landing page

### A.2.3. Manajemen Penyewa & Kontrak (Tenants & Contracts)

- CRUD penyewa & kontrak (`tenant_contracts`)
- Upload dokumen (KTP/identitas)
- Riwayat kontrak per kamar
- Perpanjangan / pengakhiran kontrak
- Notifikasi kontrak mendekati berakhir
- Deposit tracking

### A.2.4. Pembayaran & Invoice

- **Generate invoice otomatis** tiap bulan (scheduler)
- Pencatatan pembayaran manual & verifikasi
- Status pembayaran: `current` / `overdue` / `paid_ahead`
- Cetak/unduh invoice PDF (DomPDF)
- Riwayat pembayaran per penyewa
- Perhitungan denda keterlambatan (opsional/konfigurabel)

### A.2.5. Pengingat Jatuh Tempo (Reminders)

- Reminder otomatis H-3 & H+1 jatuh tempo
- Kanal: Email + WhatsApp (via gateway pihak ketiga) + notifikasi in-app
- Template pesan yang bisa dikustomisasi

### A.2.6. Laporan Keuangan

- Laporan pemasukan (sewa, deposit) & pengeluaran (maintenance, operasional)
- Filter periode (bulanan/tahunan/kustom)
- Laba bersih per periode
- Export **PDF & Excel**
- Grafik tren pendapatan & okupansi

### A.2.7. Manajemen Maintenance

- Pencatatan permintaan perbaikan per kamar
- Status: open / in-progress / done
- Biaya maintenance (masuk ke laporan pengeluaran)
- Set kamar ke status `maintenance` otomatis

### A.2.8. Rating & Catatan Penyewa

- Rating penyewa oleh pemilik (ketepatan bayar, kebersihan, dll.)
- Catatan/riwayat perilaku penyewa
- Penanda penyewa bermasalah (blacklist internal)

### A.2.9. Pengaturan (Settings)

- Profil properti (nama, alamat, logo)
- Manajemen user/staff & role
- Konfigurasi denda, template invoice, & reminder
- Pengaturan rekening pembayaran

## A.3. Usulan Skema Database (Pengembangan)

Skema minimum (`rental_rooms`, `tenant_contracts`) dipertahankan, dengan tambahan tabel berikut:

```sql
-- Foto kamar (banyak foto per kamar)
CREATE TABLE room_photos (
  id INT PRIMARY KEY AUTO_INCREMENT,
  room_id INT NOT NULL,
  path VARCHAR(255) NOT NULL,
  is_primary BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (room_id) REFERENCES rental_rooms(id) ON DELETE CASCADE
);

-- Master fasilitas (many-to-many ke kamar)
CREATE TABLE facilities (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  icon VARCHAR(100)
);

CREATE TABLE room_facility (
  room_id INT NOT NULL,
  facility_id INT NOT NULL,
  PRIMARY KEY (room_id, facility_id),
  FOREIGN KEY (room_id) REFERENCES rental_rooms(id) ON DELETE CASCADE,
  FOREIGN KEY (facility_id) REFERENCES facilities(id) ON DELETE CASCADE
);

-- Invoice / tagihan bulanan
CREATE TABLE invoices (
  id INT PRIMARY KEY AUTO_INCREMENT,
  contract_id INT NOT NULL,
  invoice_number VARCHAR(30) UNIQUE NOT NULL,
  period_month DATE NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  late_fee DECIMAL(10,2) DEFAULT 0,
  due_date DATE NOT NULL,
  status ENUM('unpaid','paid','overdue','partial') DEFAULT 'unpaid',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (contract_id) REFERENCES tenant_contracts(id) ON DELETE CASCADE
);

-- Pembayaran
CREATE TABLE payments (
  id INT PRIMARY KEY AUTO_INCREMENT,
  invoice_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  paid_at DATE NOT NULL,
  method ENUM('cash','transfer','ewallet') DEFAULT 'transfer',
  proof VARCHAR(255),
  verified_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

-- Pengeluaran (operasional & maintenance)
CREATE TABLE expenses (
  id INT PRIMARY KEY AUTO_INCREMENT,
  room_id INT,
  category VARCHAR(100) NOT NULL,
  description TEXT,
  amount DECIMAL(10,2) NOT NULL,
  spent_at DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (room_id) REFERENCES rental_rooms(id) ON DELETE SET NULL
);

-- Permintaan maintenance
CREATE TABLE maintenance_requests (
  id INT PRIMARY KEY AUTO_INCREMENT,
  room_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  description TEXT,
  status ENUM('open','in_progress','done') DEFAULT 'open',
  cost DECIMAL(10,2) DEFAULT 0,
  reported_at DATE NOT NULL,
  resolved_at DATE,
  FOREIGN KEY (room_id) REFERENCES rental_rooms(id) ON DELETE CASCADE
);

-- Rating penyewa
CREATE TABLE tenant_ratings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  contract_id INT NOT NULL,
  payment_score TINYINT,
  cleanliness_score TINYINT,
  behavior_score TINYINT,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (contract_id) REFERENCES tenant_contracts(id) ON DELETE CASCADE
);

-- Pengajuan sewa dari landing page
CREATE TABLE booking_requests (
  id INT PRIMARY KEY AUTO_INCREMENT,
  room_id INT NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100),
  message TEXT,
  preferred_start DATE,
  status ENUM('new','contacted','approved','rejected') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (room_id) REFERENCES rental_rooms(id) ON DELETE CASCADE
);
```

---

# BAGIAN B — Landing Page Client-Side (React)

## B.1. Tech Stack

- **Framework:** React (Vite) + TypeScript
- **Styling:** Tailwind CSS
- **Data fetching:** Axios / TanStack Query
- **Real-time:** Laravel Echo + WebSocket (Reverb/Pusher) untuk update status kamar live
- **Sumber data:** REST API Laravel (Sanctum untuk endpoint terproteksi, endpoint publik untuk listing)

## B.2. Fitur Utama

### B.2.1. Tampilan Kamar Kosong Real-Time

- Daftar kamar berstatus `available` ditampilkan otomatis
- **Update real-time**: saat status kamar berubah di admin (terisi/maintenance), listing publik langsung ter-update tanpa refresh (via WebSocket broadcast)
- Badge "Tersedia" / "Baru saja kosong"

### B.2.2. Pencarian & Filter

- Filter berdasarkan: tipe kamar (Standard/AC/En-Suite), rentang harga, lantai, fasilitas
- Sorting: harga termurah/termahal, terbaru
- Pencarian kata kunci

### B.2.3. Detail Kamar

- Galeri foto kamar
- Spesifikasi: harga/bulan, luas (m²), kapasitas, lantai, fasilitas
- Status ketersediaan real-time
- Tombol "Ajukan Sewa"

### B.2.4. Form Pengajuan Sewa

- Form: nama, no. HP, email, tanggal mulai, pesan
- Submit → masuk ke tabel `booking_requests` di admin
- Notifikasi ke owner/admin saat ada pengajuan baru

### B.2.5. Halaman Pendukung

- Hero/landing dengan highlight kamar unggulan (featured)
- Tentang properti & lokasi (maps)
- Kontak (WhatsApp, telepon)
- FAQ

## B.3. Kontrak API (Contoh Endpoint Publik)

```
GET  /api/rooms/available        → daftar kamar kosong (+ filter query)
GET  /api/rooms/{id}             → detail kamar + foto + fasilitas
GET  /api/facilities             → master fasilitas (untuk filter)
POST /api/booking-requests       → submit pengajuan sewa
WS   channel: rooms.availability → broadcast perubahan status kamar (real-time)
```

---

## 4. User Flow Singkat

```mermaid
flowchart LR
    A["Calon Penyewa"] -->|Buka Landing Page React| B["Lihat Kamar Kosong Real-time"]
    B --> C["Filter & Lihat Detail"]
    C --> D["Ajukan Sewa"]
    D -->|POST API| E["booking_requests"]
    E --> F["Notifikasi ke Admin"]
    F --> G["Admin Laravel: Verifikasi & Buat Kontrak"]
    G --> H["Status Kamar jadi occupied"]
    H -->|Broadcast WebSocket| B
```

## 5. Non-Functional Requirements

- **Keamanan:** Validasi input, proteksi CSRF, rate limiting API, hashing password, autorisasi berbasis role.
- **Performa:** Pagination & caching untuk listing kamar; query teroptimasi (eager loading relasi).
- **Responsif:** Landing page & dashboard mobile-friendly.
- **Reliabilitas:** Queue untuk job berat (kirim email/WA, generate invoice).
- **Maintainability:** Mengikuti konvensi Laravel; testing dengan Pest; code style dengan Pint.

## 6. Roadmap / Milestone (Saran)

- [ ]  **M1 — Fondasi:** Build manual Laravel 13 + koneksi MySQL `db_kost`, auth (Fortify+Sanctum), RBAC, migrasi DB
- [ ]  **M2 — Core Admin:** CRUD kamar, penyewa, kontrak + upload foto
- [ ]  **M3 — Keuangan:** Invoice otomatis, pembayaran, laporan + PDF
- [ ]  **M4 — Otomasi:** Reminder jatuh tempo (email/WA), scheduler
- [ ]  **M5 — API & Landing:** REST API publik + React landing page
- [ ]  **M6 — Real-time:** WebSocket broadcast status kamar
- [ ]  **M7 — Pelengkap:** Maintenance, rating penyewa, polish & testing

<aside>
💡

PRD ini bersifat draft yang bisa kamu kembangkan. Beri tahu aku kalau mau aku detailkan salah satu bagian — misalnya ERD lengkap, spesifikasi API per-endpoint, atau wireframe halaman.

</aside>

[Build Prompt — AI IDE (Laravel 13 Dashboard)](Build%20Prompt%20%E2%80%94%20AI%20IDE%20(Laravel%2013%20Dashboard)%200d37d4f04a914ca5a3730d874984d028.md)

[ERD + Migration & Model Laravel](ERD%20+%20Migration%20&%20Model%20Laravel%20236655fb843648b599a521fd5bfdbb0b.md)

[Spesifikasi API — Penghubung Dashboard & Landing Page](Spesifikasi%20API%20%E2%80%94%20Penghubung%20Dashboard%20&%20Landing%20P%208472eaea5bdc4b0484b3c34ac40fc73d.md)

[Prompt — Google AI Studio (React Landing Page)](Prompt%20%E2%80%94%20Google%20AI%20Studio%20(React%20Landing%20Page)%209d7f3f0ef2ff4b4bbfa2fce85f6745c3.md)