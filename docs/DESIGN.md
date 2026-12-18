# LibraTrack — System Architecture & Design

Version: 1.0
Status: Initial Architecture

## 1. System Overview

LibraTrack adalah sistem pencatatan kunjungan perpustakaan berbasis IoT
yang mengintegrasikan RFID, ESP32, Laravel, dan MySQL.

Alur sistem:

RFID Card
    |
MFRC522 Reader
    |
ESP32
    |
Wi-Fi / HTTP JSON
    |
Laravel REST API
    |
Business Logic
    |
MySQL Database
    |
Administrator Dashboard

## 2. Technology Stack

Backend:
- Laravel 12
- PHP 8.2
- Eloquent ORM

Frontend:
- Laravel Blade
- Tailwind CSS
- Vite
- JavaScript

Database:
- MySQL 8
- phpMyAdmin sebagai database management interface

IoT:
- ESP32
- MFRC522
- MicroPython
- Wi-Fi
- HTTP/JSON

Version Control:
- Git
- GitHub

## 3. Architecture Layers

### 3.1 Device Layer

ESP32 bertanggung jawab:
- Membaca UID kartu RFID.
- Mengirim UID ke backend.
- Menerima hasil validasi.
- Mengontrol buzzer berdasarkan respons backend.

ESP32 bukan sumber utama validasi identitas mahasiswa.

### 3.2 Application Layer

Laravel bertanggung jawab:
- Menerima request perangkat.
- Memvalidasi token perangkat.
- Memvalidasi UID mahasiswa.
- Memeriksa status mahasiswa.
- Mencegah kunjungan duplikat.
- Menyimpan data kunjungan.
- Menyediakan dashboard administrator.

### 3.3 Database Layer

MySQL menyimpan:
- Akun administrator.
- Data mahasiswa.
- Data perangkat.
- Riwayat kunjungan.

Waktu kunjungan resmi ditentukan oleh server.

## 4. Database Design

### 4.1 users

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary Key |
| name | VARCHAR(255) | Required |
| email | VARCHAR(255) | Unique |
| password | VARCHAR(255) | Hashed |
| timestamps | TIMESTAMP | Laravel |

Fungsi: menyimpan akun administrator.

### 4.2 students

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary Key |
| nim | VARCHAR(30) | Unique |
| name | VARCHAR(255) | Required |
| study_program | VARCHAR(150) | Nullable |
| rfid_uid | VARCHAR(50) | Unique |
| is_active | BOOLEAN | Default true |
| timestamps | TIMESTAMP | Laravel |

Fungsi: menyimpan data mahasiswa dan UID RFID.

### 4.3 devices

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary Key |
| device_code | VARCHAR(50) | Unique |
| name | VARCHAR(150) | Required |
| location | VARCHAR(150) | Nullable |
| api_token_hash | VARCHAR(255) | Required |
| is_active | BOOLEAN | Default true |
| last_seen_at | TIMESTAMP | Nullable |
| timestamps | TIMESTAMP | Laravel |

Fungsi: menyimpan identitas dan status perangkat.

Token perangkat harus disimpan dalam bentuk hash.

### 4.4 visits

| Column | Type | Constraint |
|---|---|---|
| id | BIGINT | Primary Key |
| student_id | BIGINT | Foreign Key |
| device_id | BIGINT | Foreign Key |
| visited_at | TIMESTAMP | Required |
| timestamps | TIMESTAMP | Laravel |

Fungsi: menyimpan riwayat kunjungan mahasiswa.

### 4.5 Relationships

- Student hasMany Visits.
- Device hasMany Visits.
- Visit belongsTo Student.
- Visit belongsTo Device.

### 4.6 Data Integrity

- NIM unik.
- UID RFID unik.
- Device code unik.
- Foreign key harus valid.
- Riwayat tidak boleh terhapus saat mahasiswa dinonaktifkan.
- Gunakan database transaction.
- Pencegahan duplikasi harus aman terhadap request bersamaan.

## 5. API Contract

Endpoint:

POST /api/attendance/scan

Authentication:

Bearer Token perangkat.

Request JSON:

{
  "uid": "F1:82:1F:98",
  "device_code": "RFID-001"
}

Successful response:

{
  "success": true,
  "message": "Attendance recorded",
  "data": {
    "student_name": "Example Student",
    "visited_at": "2026-12-18T08:00:00+07:00"
  }
}

Error conditions:
- Invalid device token.
- Device not registered.
- Device inactive.
- Unknown RFID UID.
- Student inactive.
- Duplicate scan.
- Network error.
- Internal server error.

Gunakan HTTP status code yang sesuai.
Jangan mengirim informasi sensitif mahasiswa ke perangkat.

## 6. Attendance Business Logic

1. ESP32 membaca UID.
2. ESP32 mengirim UID dan device_code.
3. Backend memvalidasi perangkat.
4. Backend memvalidasi token.
5. Backend mencari mahasiswa berdasarkan UID.
6. Backend memastikan mahasiswa aktif.
7. Backend memeriksa duplikasi.
8. Backend menyimpan kunjungan.
9. Backend mengirim respons kepada ESP32.

### Duplicate Prevention

Aturan awal: tap berulang dalam 30 detik tidak menghasilkan
kunjungan baru.

Implementasi wajib mempertimbangkan:
- Request bersamaan.
- Retry akibat jaringan.
- Transaksi database.
- Idempotency atau mekanisme atomic yang sesuai.

Jangan hanya mengandalkan query pengecekan sebelum insert.

Cooldown 30 detik masih dapat disesuaikan setelah pengujian.

## 7. Security Architecture

- Administrator wajib login.
- Password wajib di-hash.
- API perangkat menggunakan bearer token.
- Token perangkat disimpan sebagai hash.
- Endpoint perangkat menggunakan rate limiting.
- Semua input divalidasi.
- Gunakan HTTPS di production.
- Lindungi route administrasi.
- Jangan mengekspos data pribadi mahasiswa.
- Jangan menyimpan credential di repository.

## 8. UI/UX Design System

### Design Direction

Modern University Technology Dashboard.

Karakter:
- Modern.
- Bersih.
- Profesional.
- Teknologi.
- Mudah digunakan.
- Tidak berlebihan.

### Color Palette

| Token | Hex |
|---|---|
| Primary | #1646B8 |
| Primary Dark | #0B286B |
| Primary Hover | #123B9C |
| Primary Light | #EAF1FF |
| White | #FFFFFF |
| Background | #F5F8FF |
| Text Primary | #172554 |
| Text Secondary | #64748B |
| Border | #E2E8F0 |
| Success | #16A34A |
| Warning | #D97706 |
| Danger | #DC2626 |

### Typography

Font utama: Inter.
Fallback: system-ui, sans-serif.

### Layout Direction

Mengadaptasi komposisi dashboard referensi:
- Sidebar navigasi di kiri.
- Topbar dengan judul, notifikasi, dan profil admin.
- Welcome banner.
- Statistik dalam bentuk cards.
- Grafik aktivitas kunjungan.
- Tabel kunjungan terbaru.
- Panel informasi tambahan di kanan.
- Kalender dan status perangkat.

### Navigation

1. Dashboard
2. Mahasiswa
3. Perangkat RFID
4. Riwayat Kunjungan
5. Laporan
6. Pengaturan

### Dashboard Components

- Welcome Banner.
- Total Students Card.
- Today's Visits Card.
- Monthly Visits Card.
- Active Devices Card.
- Visit Analytics Chart.
- Recent Visits Table.
- Device Status Panel.
- Calendar Panel.

### Responsive Design

Desktop:
- Sidebar terlihat.
- Konten utama dan panel kanan menggunakan multi-column layout.

Tablet:
- Sidebar dapat diperkecil atau menjadi drawer.

Mobile:
- Sidebar menjadi drawer.
- Statistik menggunakan grid responsif.
- Tabel dapat digulir horizontal.
- Konten mudah dibaca.

### UI Principles

- Hierarki visual jelas.
- Warna konsisten.
- Spacing konsisten.
- Reusable Blade components.
- Loading, empty, success, dan error states.
- Kontras dan aksesibilitas diperhatikan.
- Tidak menggunakan data ilustrasi sebagai data produksi.
- Jangan membuat logo kampus tanpa aset resmi.

## 9. Proposed Project Structure

app/
  Http/
    Controllers/
      Admin/
      Api/
    Middleware/
  Models/
  Services/

database/
  migrations/
  seeders/

resources/
  views/
    layouts/
    components/
    dashboard/
    students/
    devices/
    visits/
    reports/
    settings/

routes/
  web.php
  api.php

docs/
  PRD.md
  AGEND.md
  DESIGN.md

firmware/
  esp32/
    main.py
    mfrc522.py
    config.example.py

GEMINI.md

## 10. Implementation Strategy

1. Audit project dan environment.
2. Konfigurasi MySQL.
3. Implementasi database migrations.
4. Implementasi model dan relasi.
5. Implementasi autentikasi admin.
6. Implementasi API perangkat.
7. Implementasi manajemen mahasiswa.
8. Implementasi manajemen perangkat.
9. Implementasi pencatatan kunjungan.
10. Implementasi dashboard.
11. Integrasi ESP32.
12. Testing.
13. Deployment.

## 11. Architecture Constraints

- Jangan mengganti MySQL menjadi PostgreSQL.
- Jangan mengganti Laravel tanpa persetujuan.
- Jangan memindahkan validasi mahasiswa ke ESP32.
- Jangan membuat fitur pencatatan keluar.
- Jangan menghapus riwayat kunjungan secara otomatis.
- Jangan mengimplementasikan fitur di luar MVP tanpa persetujuan.
- Jangan mengubah desain utama tanpa alasan dan persetujuan.

## 12. Open Technical Decisions

- Model ESP32 dan konfigurasi pin.
- Ketersediaan Wi-Fi.
- Jenis kartu RFID.
- Durasi cooldown final.
- Strategi idempotency dan retry.
- Hosting dan deployment.
- Backup database.
