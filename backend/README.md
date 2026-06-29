# Sistem Manajemen Kos & Kontrakan

Aplikasi pengelolaan properti sewa (kos/kontrakan) berbasis **Laravel 13 + Livewire 4 + Flux UI**, dengan **REST API publik** untuk landing page React dan **real-time broadcast** ketersediaan kamar via Laravel Reverb.

## Fitur

- **Dashboard**: statistik kamar, occupancy rate, pendapatan bulan ini vs lalu, kontrak overdue, grafik pendapatan 12 bulan, jatuh tempo 7 hari, aktivitas terbaru.
- **Kamar**: CRUD, upload multi-foto (galeri + foto utama), status (available/occupied/maintenance), filter (tipe/lantai/harga/status), fasilitas many-to-many, penanda unggulan.
- **Penyewa & Kontrak**: CRUD, upload dokumen identitas, riwayat kontrak per kamar, perpanjang/akhiri kontrak, deposit tracking, blacklist internal.
- **Invoice & Pembayaran**: generate invoice bulanan otomatis (scheduler), catat & verifikasi pembayaran, status (unpaid/paid/overdue/partial), unduh PDF (DomPDF), denda keterlambatan konfigurabel.
- **Pengingat**: reminder otomatis H-3 & H+1 via email + in-app + WhatsApp (gateway pluggable), template pesan dikustomisasi.
- **Laporan Keuangan**: pemasukan (sewa/deposit) & pengeluaran, filter periode (bulanan/tahunan/kustom), laba bersih, export PDF & Excel (CSV), grafik tren.
- **Maintenance**: permintaan per kamar, workflow open/in_progress/done, biaya otomatis masuk pengeluaran, kamar auto-set maintenance.
- **Rating & Catatan Penyewa**: skor bayar/kebersihan/perilaku, riwayat, blacklist.
- **Pengaturan**: profil properti + logo, manajemen user/role, denda & jatuh tempo, rekening, template pesan.
- **API Publik**: listing kamar tersedia, detail kamar, fasilitas, submit pengajuan sewa.
- **Real-time**: broadcast perubahan status kamar pada channel publik `rooms.availability`.

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13, PHP 8.3+ |
| Admin UI | Livewire 4 (single-file pages) + Flux UI |
| Auth | Fortify (login + 2FA), Sanctum (API tokens) |
| RBAC | Custom middleware `role` (owner, admin) |
| Database | MySQL (`db_kost`) |
| PDF | barryvdh/laravel-dompdf |
| Realtime | Laravel Reverb (WebSocket) + Echo |
| Queue/Scheduler | database driver |
| Testing | Pest · Code style: Pint |

## Persyaratan

- PHP 8.3+
- Composer
- Node.js + NPM
- MySQL (database `db_kost` sudah dibuat)

## Setup

```bash
# 1. Dependencies
composer install
npm install

# 2. Environment
cp .env.example .env
php artisan key:generate
# Sesuaikan kredensial DB di .env (DB_DATABASE=db_kost)

# 3. Migrasi + data contoh (Indonesia)
php artisan migrate --seed

# 4. Storage symlink (foto kamar, dokumen, bukti bayar)
php artisan storage:link

# 5. Build aset frontend
npm run build      # atau: npm run dev

# 6. Jalankan
php artisan serve
```

### Akun default (seeder)

| Role | Email | Password |
|---|---|---|
| Owner | `owner@kost.test` | `password` |
| Admin | `admin@kost.test` | `password` |

## Menjalankan Background Worker & Realtime

```bash
# Queue worker (email/WA/in-app, generate invoice berat)
php artisan queue:work

# Scheduler (invoice bulanan + reminder harian) — di server gunakan cron:
# * * * * * cd /path && php artisan schedule:run >> /dev/null 2>&1
php artisan schedule:work

# Reverb WebSocket server (real-time ketersediaan kamar)
php artisan reverb:start
```

## Perintah Terjadwal

| Perintah | Jadwal | Fungsi |
|---|---|---|
| `php artisan invoices:generate [--month=YYYY-MM]` | Tgl 1 tiap bulan, 01:00 | Buat invoice sewa untuk semua kontrak aktif |
| `php artisan invoices:remind` | Harian, 08:00 | Reminder H-3 & H+1 + terapkan denda |

## REST API Publik

Base URL: `/api` (rate-limited).

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/rooms/available` | Kamar tersedia. Filter: `type`, `min_price`, `max_price`, `floor`, `facilities[]`, `q`, `sort` (`price_asc`/`price_desc`/`newest`), `per_page` |
| GET | `/api/rooms/{id}` | Detail kamar + foto + fasilitas |
| GET | `/api/facilities` | Master fasilitas |
| POST | `/api/booking-requests` | Submit pengajuan sewa |

Respons memakai envelope konsisten: `{ "success": bool, "data": ..., "message": ..., "errors": ... }`.

### Contoh POST booking

```json
{
  "room_id": 1,
  "full_name": "Budi Santoso",
  "phone": "08123456789",
  "email": "budi@example.com",
  "message": "Tertarik menyewa",
  "preferred_start": "2026-07-01"
}
```

## Real-time (React / Laravel Echo)

Channel publik **`rooms.availability`**, event **`room.availability.changed`** dipicu setiap kali status kamar berubah.

```js
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
const echo = new Echo({
  broadcaster: 'reverb',
  key: import.meta.env.VITE_REVERB_APP_KEY,
  wsHost: import.meta.env.VITE_REVERB_HOST,
  wsPort: import.meta.env.VITE_REVERB_PORT,
  forceTLS: false,
  enabledTransports: ['ws', 'wss'],
});

echo.channel('rooms.availability')
  .listen('.room.availability.changed', (e) => {
    console.log('Room updated:', e); // { id, room_code, type, status, monthly_price, is_featured }
  });
```

## Variabel `.env` Penting

```env
# Database
DB_CONNECTION=mysql
DB_DATABASE=db_kost
DB_USERNAME=root
DB_PASSWORD=

# Queue & broadcast
QUEUE_CONNECTION=database
BROADCAST_CONNECTION=reverb

# Reverb (WebSocket)
REVERB_APP_ID=kost-app
REVERB_APP_KEY=kost-key
REVERB_APP_SECRET=kost-secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http

# Frontend (Vite/React)
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"

# WhatsApp gateway (pluggable; kosongkan untuk menonaktifkan)
WHATSAPP_ENABLED=false
WHATSAPP_API_URL=
WHATSAPP_API_TOKEN=

# File storage (ganti ke s3 untuk produksi)
FILESYSTEM_DISK=local

# Mail (default log; ganti ke SMTP untuk produksi)
MAIL_MAILER=log
```

## Testing

Tes menggunakan MySQL pada database terpisah `db_kost_test` (buat sekali: `CREATE DATABASE db_kost_test;`).

```bash
# Seluruh suite
php artisan test --compact

# Per file / filter
php artisan test --compact tests/Feature/InvoicePaymentTest.php
php artisan test --compact --filter="late fee"

# Code style
vendor/bin/pint

# Static analysis (opsional)
vendor/bin/phpstan analyse
```

## Struktur Penting

```
app/
├── Console/Commands/      # invoices:generate, invoices:remind
├── Events/                # RoomAvailabilityChanged (broadcast)
├── Http/
│   ├── Controllers/Api/   # Room, Facility, BookingRequest (REST)
│   ├── Middleware/        # EnsureUserHasRole (alias: role)
│   ├── Requests/          # BookingRequestRequest
│   └── Resources/         # Room, RoomDetail, Facility (API shaping)
├── Models/                # 12 model domain
├── Notifications/         # InvoiceReminder, BookingReceived
├── Policies/              # RentalRoom, TenantContract
└── Services/              # Room, Contract, Invoice, Payment, Maintenance, Reminder, Report, WhatsApp

resources/views/pages/     # Livewire 4 single-file pages (admin)
routes/                    # web, api, channels, console (scheduler)
```
