<div align="center">
  <img src="./frontend/public/favicon.svg" alt="KostKu Logo" width="80" height="80">
  <h1 align="center">KostKu</h1>
  <p align="center">
    <strong>Sistem Manajemen Kos & Kontrakan Premium</strong>
    <br />
    Platform modern real-time untuk manajemen properti kost dengan antarmuka memukau.
  </p>
</div>

---

## Tentang Proyek

**KostKu** adalah sebuah ekosistem *Fullstack* (Aplikasi Web) berskala produksi yang dirancang khusus untuk mempermudah pemilik kost dalam memanajemen kamar, kontrak penyewa, dan penagihan, sekaligus memberikan pengalaman (*User Experience*) kelas atas bagi calon penyewa. 

Sistem ini menggunakan arsitektur **Monorepo** yang memisahkan aplikasi utama menjadi dua layanan independen: *Backend* (Sistem Panel Admin & API) dan *Frontend* (Portal Interaktif Calon Penyewa).

---

## Arsitektur Teknologi

### Backend (Laravel 11)
Bertindak sebagai otak utama (API) dan *Dashboard* Admin.
- **Framework**: Laravel 11.x
- **Admin Panel**: Livewire v3 + Flux UI (Komponen premium, sangat responsif).
- **Real-Time Engine**: Laravel Reverb (WebSockets) untuk penyiaran ketersediaan kamar secara *real-time*.
- **Database**: MySQL / SQLite.

### Frontend (React + Vite)
Portal *showcase* bagi calon penyewa kos dengan desain UI/UX kelas atas.
- **Library**: React 18 (menggunakan TypeScript & Vite).
- **Styling**: Tailwind CSS (Utility-first framework).
- **Animasi Kelas Atas**: 
  - **GSAP (GreenSock)** untuk transisi halaman raksasa (*ElaraReveal*).
  - **Framer Motion** untuk korsel kamar interaktif berbasis seret (*DragCarousel*).
- **Performance**: Pemecahan kode (*Code Splitting*) dan *Lazy Loading* agar pemuatan secepat kilat.

---

## Fitur Unggulan

- **Ketersediaan Real-time**: Jumlah kamar kosong dan metrik *dashboard* diperbarui secara langsung (*live*) tanpa *refresh* menggunakan WebSockets (Reverb).
- **Animasi Web Modern**: Transisi halaman *cinematic*, *scroll-driven animations*, dan efek *mix-blend* yang memberikan impresi mewah.
- **Responsif Sepenuhnya**: Tampilan sempurna mulai dari gawai pintar (layar sempit) hingga *monitor ultrawide*.
- **Dashboard Admin Profesional**: Pengelolaan properti, transaksi, kontrak penyewa, dan *maintenance* yang komprehensif.

---

## Panduan Memulai (Instalasi)

Karena menggunakan struktur monorepo, Anda harus menjalankan *Backend* dan *Frontend* di dua terminal yang berbeda.

### 1. Menjalankan Backend (Terminal 1)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed

# Menjalankan server aplikasi
php artisan serve

# Menjalankan WebSocket Server (Terminal Baru)
php artisan reverb:start
```
*Akses Admin Dashboard di: http://localhost:8000/dashboard*

### 2. Menjalankan Frontend (Terminal 2)
```bash
cd frontend
npm install

# Menjalankan Vite Dev Server
npm run dev
```
*Akses Portal Pengguna di: http://localhost:3000*

---

## Lisensi
Proyek Sistem Manajemen KostKu ini merupakan sistem properti komersial eksklusif. Dibuat dan dirancang menggunakan praktik terbaik industri perangkat lunak masa kini.
