# LibraTrack — Development Agenda

Version: 1.0

## Phase 1 — Project Initialization
- [x] Membuat repository GitHub.
- [x] Clone repository.
- [x] Instalasi Laravel.
- [ ] Menyiapkan dokumentasi.
- [ ] Menyiapkan struktur project.

## Phase 2 — Requirement Analysis
- [ ] Validasi kebutuhan sistem.
- [ ] Finalisasi business rules.
- [ ] Finalisasi cooldown RFID.
- [ ] Identifikasi kebutuhan administrator.
- [ ] Validasi kebutuhan hardware.

## Phase 3 — Hardware Validation
- [ ] Identifikasi model ESP32.
- [ ] Pengujian MFRC522.
- [ ] Pengujian pembacaan UID.
- [ ] Pengujian buzzer.
- [ ] Pengujian Wi-Fi.
- [ ] Pengujian HTTP request.

## Phase 4 — System Architecture
- [ ] Menentukan arsitektur sistem.
- [ ] Membuat ERD.
- [ ] Menentukan struktur tabel.
- [ ] Menentukan relasi database.
- [ ] Menentukan API contract.
- [ ] Menentukan autentikasi perangkat.
- [ ] Menentukan idempotency dan pencegahan duplikasi.

## Phase 5 — UI/UX Design
- [ ] Menetapkan design system.
- [ ] Prototype dashboard.
- [ ] Desain halaman mahasiswa.
- [ ] Desain halaman perangkat RFID.
- [ ] Desain riwayat kunjungan.
- [ ] Desain laporan.
- [ ] Desain pengaturan.
- [ ] Responsive design.

## Phase 6 — Backend Development
- [ ] Konfigurasi MySQL.
- [ ] Membuat database migrations.
- [ ] Membuat models dan relationships.
- [ ] Autentikasi administrator.
- [ ] Student management.
- [ ] Device management.
- [ ] RFID attendance API.
- [ ] Visit management.
- [ ] Reports.

## Phase 7 — IoT Integration
- [ ] Firmware ESP32.
- [ ] Integrasi RFID.
- [ ] Integrasi Wi-Fi.
- [ ] Integrasi API.
- [ ] Feedback buzzer.
- [ ] Pengujian end-to-end.

## Phase 8 — Frontend Development
- [ ] Dashboard layout.
- [ ] Sidebar dan topbar.
- [ ] Statistik.
- [ ] Grafik kunjungan.
- [ ] Tabel kunjungan.
- [ ] Manajemen mahasiswa.
- [ ] Manajemen perangkat.
- [ ] Laporan.

## Phase 9 — Testing & QA
- [ ] Unit testing.
- [ ] Feature testing.
- [ ] API testing.
- [ ] Database testing.
- [ ] RFID integration testing.
- [ ] Security testing.
- [ ] Responsive testing.
- [ ] User acceptance testing.

## Phase 10 — Deployment
- [ ] Menentukan hosting.
- [ ] Menyiapkan production environment.
- [ ] Konfigurasi database.
- [ ] Konfigurasi HTTPS.
- [ ] Deployment Laravel.
- [ ] Pengujian production.
- [ ] Dokumentasi penggunaan.

## Development Principles

1. Selesaikan MVP sebelum fitur tambahan.
2. Jangan implementasikan kebutuhan yang belum disepakati.
3. Dokumentasikan keputusan arsitektur.
4. Uji setiap modul sebelum integrasi.
5. Jangan mengubah teknologi utama tanpa persetujuan.
