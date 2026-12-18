# LibraTrack
## Product Requirements Document

Version: 1.0

## 1. Product Overview

LibraTrack (Library Visitor Tracking System) adalah sistem pencatatan
kunjungan perpustakaan berbasis Internet of Things (IoT) menggunakan
RFID dan ESP32.

Sistem membantu administrator perpustakaan mencatat, memantau, dan
mengelola aktivitas kunjungan mahasiswa secara digital.

## 2. Problem Statement

Pencatatan manual memiliki beberapa keterbatasan:
- Proses pencatatan membutuhkan waktu.
- Risiko kesalahan pencatatan.
- Rekapitulasi kunjungan tidak praktis.
- Data sulit dipantau secara langsung.

LibraTrack mengotomatisasi pencatatan melalui kartu RFID.

## 3. Product Goals

- Mengotomatisasi pencatatan kunjungan.
- Mengurangi kesalahan pencatatan manual.
- Menyediakan penyimpanan data terpusat.
- Menampilkan statistik kunjungan.
- Memudahkan administrasi mahasiswa dan perangkat.

## 4. Target Users

### Administrator
- Mengelola data mahasiswa.
- Mengelola perangkat RFID.
- Melihat riwayat kunjungan.
- Melihat statistik dan laporan.
- Mengelola akun administrator.

### Mahasiswa
- Menggunakan kartu RFID untuk mencatat kunjungan.
- Tidak memerlukan login dashboard.

## 5. Core Features

### Dashboard
- Total mahasiswa.
- Kunjungan hari ini.
- Kunjungan bulan ini.
- Perangkat aktif.
- Grafik kunjungan.
- Aktivitas terbaru.

### Student Management
- Tambah mahasiswa.
- Edit data mahasiswa.
- Detail mahasiswa.
- Pendaftaran UID RFID.
- Status aktif/nonaktif.
- Pencarian dan pagination.

### Device Management
- Registrasi perangkat.
- Kode perangkat.
- Nama dan lokasi.
- Status perangkat.
- Waktu terakhir perangkat terhubung.

### Visit History
- Daftar kunjungan.
- Identitas mahasiswa.
- Waktu kunjungan.
- Perangkat yang digunakan.
- Filter tanggal dan pencarian.

### Reports
- Rekap kunjungan harian.
- Rekap kunjungan bulanan.
- Statistik kunjungan.
- Ekspor laporan sebagai pengembangan lanjutan.

## 6. Functional Requirements

FR-01: ESP32 membaca UID kartu RFID.
FR-02: ESP32 mengirim UID ke backend melalui Wi-Fi.
FR-03: Backend memvalidasi identitas perangkat.
FR-04: Backend memvalidasi UID mahasiswa.
FR-05: Backend mencatat kunjungan yang valid.
FR-06: Backend menolak mahasiswa nonaktif.
FR-07: Backend mencegah pencatatan tap berulang.
FR-08: Administrator dapat mengelola mahasiswa.
FR-09: Administrator dapat mengelola perangkat.
FR-10: Administrator dapat melihat riwayat kunjungan.
FR-11: Administrator dapat melihat statistik dan laporan.

## 7. Business Rules

- NIM harus unik.
- UID RFID harus unik.
- Hanya mahasiswa aktif yang dapat mencatat kunjungan.
- Hanya perangkat aktif dan terdaftar yang dapat mengirim scan.
- Waktu kunjungan ditentukan oleh server.
- Sistem hanya mencatat kunjungan masuk, bukan keluar.
- Cooldown awal tap berulang adalah 30 detik.
- Mahasiswa dapat berkunjung kembali setelah cooldown.
- Riwayat kunjungan harus tetap tersimpan.
- Menonaktifkan mahasiswa tidak menghapus riwayatnya.

## 8. Non-Functional Requirements

- Security: autentikasi admin dan perangkat.
- Performance: respons scan cepat.
- Reliability: penanganan kegagalan jaringan.
- Maintainability: kode modular.
- Usability: dashboard mudah digunakan.
- Responsive: mendukung desktop, tablet, dan mobile.

## 9. Technology Stack

- Laravel 12
- PHP 8.2
- MySQL 8
- Blade
- Tailwind CSS
- Vite
- ESP32
- MFRC522
- MicroPython
- HTTP/JSON
- Git/GitHub

## 10. MVP Scope

Termasuk:
- Autentikasi administrator.
- Manajemen mahasiswa.
- Manajemen perangkat RFID.
- API penerimaan scan RFID.
- Pencatatan kunjungan.
- Dashboard.
- Riwayat kunjungan.

Di luar MVP:
- Pencatatan kunjungan keluar.
- Face recognition.
- Aplikasi mobile.
- Integrasi sistem akademik.
- Notifikasi WhatsApp.
- Analitik prediktif.

## 11. Acceptance Criteria

- UID valid menghasilkan catatan kunjungan.
- UID tidak dikenal ditolak.
- Mahasiswa nonaktif ditolak.
- Perangkat tidak terdaftar ditolak.
- Token tidak valid ditolak.
- Tap berulang tidak menghasilkan kunjungan ganda.
- Data kunjungan dapat dilihat di dashboard.
- Administrator dapat mengelola mahasiswa dan perangkat.

## 12. Open Questions

- Model ESP32 yang digunakan.
- Ketersediaan Wi-Fi perpustakaan.
- Kompatibilitas kartu RFID.
- Jumlah perangkat.
- Jumlah mahasiswa.
- Kebijakan retensi data.
- Format laporan kampus.
- Hosting production.
