# LibraTrack — Sistem Pencatatan Kunjungan Perpustakaan Berbasis IoT & RFID

**LibraTrack** adalah sistem pencatatan kunjungan perpustakaan terintegrasi yang menggabungkan perangkat Internet of Things (**ESP32 + MFRC522 RFID Reader**) dengan platform web **Laravel** dan basis data **MySQL**. Sistem beroperasi dalam mode **entry-only** (pencatatan kunjungan masuk) dengan validasi terpusat di server, mekanisme *cooldown* anti-duplikasi 30 detik, portal manajemen administrator, serta layar tampilan *real-time* non-admin untuk pengunjung mahasiswa.

---

## Tim & Dosen Capstone

### Dosen Pembimbing / Pengampu Capstone

| Peran | Nama Lengkap & Gelar | NIP / NIDN |
| :--- | :--- | :--- |
| Dosen Pengampu / Pembimbing | `[Nama Dosen Capstone]` | `[NIP / NIDN]` |

### Anggota Kelompok Capstone

| No | Nama Lengkap | NIM | Peran / Tanggung Jawab |
| :--- | :--- | :--- | :--- |
| 1 | `[Nama Anggota 1]` | `[NIM 1]` | Ketua Tim / Integrasi Sistem |
| 2 | `[Nama Anggota 2]` | `[NIM 2]` | Backend Laravel & Database |
| 3 | `[Nama Anggota 3]` | `[NIM 3]` | Frontend UI/UX & Layar Display |
| 4 | `[Nama Anggota 4]` | `[NIM 4]` | Hardware IoT & Firmware ESP32 |

---

## Arsitektur Sistem

~~~text
[Kartu RFID/NFC 13.56 MHz]
            |
            |  SPI (VSPI)
            v
   [Modul MFRC522 3.3V]
            |
            v
   [ESP32 MicroPython]
   - Normalisasi UID
   - Debounce lokal
   - Buzzer (GPIO 13) & LED (GPIO 2)
            |
            |  HTTP POST JSON (Wi-Fi 2.4 GHz)
            |  POST /api/attendance/scan
            |  Authorization: Bearer <TOKEN>
            v
    [Backend Laravel]
    - Validasi Token Hash SHA-256
    - Cek Status Mahasiswa & Perangkat
    - Cooldown Anti-Duplikasi 30 Detik
    - Simpan Data ke MySQL
            |
            +-------------------------------+
            |                               |
            v                               v
[Layar Mahasiswa (/display)]     [Portal Admin (/dashboard)]
- Polling JSON tiap 2 detik      - Manajemen Mahasiswa (/students)
- Pop-up Selamat Datang          - Manajemen Perangkat (/devices)
- Tanpa Data Sensitif            - Riwayat & Laporan (/visits, /reports)
~~~

---

## Fitur Utama

### 1. Portal Administrator (`/dashboard`)
- **Autentikasi Admin (`/login`):** Proteksi sesi administrator penuh untuk seluruh modul operasional.
- **Dashboard Analitik:** Ringkasan KPI kunjungan harian, tren kunjungan, dan status aktivitas perpustakaan.
- **Manajemen Mahasiswa (`/students`):** CRUD data mahasiswa (NIM, nama, program studi, UID kartu RFID) beserta aktivasi/penonaktifan kartu.
- **Manajemen Perangkat RFID (`/devices`):** Pendaftaran perangkat pembaca per lokasi pintu, pembuatan Bearer Token otomatis (disimpan sebagai hash SHA-256), fitur reset token, dan kontrol status aktif perangkat.
- **Riwayat & Laporan (`/visits`, `/reports`):** Pencarian riwayat tap kartu, filter periode/perangkat, dan rekap laporan kunjungan.
- **Pengaturan Akun (`/settings`):** Pembaruan profil dan kata sandi administrator.

### 2. Layar Kunjungan Mahasiswa (`/display`)
- **Akses Display-Only:** Dapat dibuka tanpa login pada monitor pintu masuk perpustakaan (mendukung filter lokasi spesifik melalui `/display?device=RFID-001`).
- **Pembaruan Real-Time:** Mengambil data terbaru setiap 2 detik melalui `/display/latest` (dilengkapi *rate limiting* dan header `Cache-Control: no-store`).
- **Pop-up Selamat Datang:** Menampilkan nama pengunjung, lokasi pintu, dan waktu masuk secara otomatis ketika kartu berhasil dipindai.
- **Privasi Data:** Tidak menampilkan maupun mengirim informasi sensitif (NIM, UID kartu RFID, atau token perangkat) ke layar publik.

### 3. Perangkat IoT & Firmware ESP32 (`firmware/esp32/`)
- Membaca UID kartu 13.56 MHz secara otomatis dan memformatnya menjadi `XX:XX:XX:XX`.
- Manajemen koneksi Wi-Fi otomatis dengan *interface reset* untuk mencegah *WiFi Internal State Error*.
- Umpan balik audio/visual menggunakan buzzer aktif (`GPIO 13`) dan LED indikator (`GPIO 2`) sesuai kode respons HTTP dari server.

---

## Teknologi yang Digunakan

| Lapisan | Teknologi |
| :--- | :--- |
| Backend Framework | Laravel (PHP 8.2+) |
| Frontend & Styling | Blade Templates, Tailwind CSS, Vite |
| Basis Data | MySQL / MariaDB (XAMPP) |
| Mikrokontroler | ESP32 DevKit v1 (MicroPython) |
| Modul Sensor | MFRC522 RFID/NFC Reader (SPI, 13.56 MHz) |
| IDE Firmware | Thonny IDE |
| Pengujian Otomatis | PHPUnit / Laravel Feature Tests |

---

## Pemasangan Perangkat Keras (Wiring Pinout)

### Daftar Komponen
- 1x Board ESP32 DevKit v1
- 1x Modul RFID Reader MFRC522 (13.56 MHz)
- 1x Buzzer Aktif DC
- Kartu / Tag RFID MIFARE Classic 1K (13.56 MHz)
- Kabel jumper female-to-female dan kabel data micro-USB / USB-C

### Tabel Pemetaan Pin ESP32

| Komponen | Pin Modul | Pin ESP32 | Fungsi | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| MFRC522 | `SDA` / `SS` | `GPIO 5` (`D5`) | Chip Select (`CS`) | SPI Bus 2 (VSPI) |
| MFRC522 | `SCK` | `GPIO 18` (`D18`) | SPI Clock | SPI Bus 2 (VSPI) |
| MFRC522 | `MOSI` | `GPIO 23` (`D23`) | Master Out Slave In | SPI Bus 2 (VSPI) |
| MFRC522 | `MISO` | `GPIO 19` (`D19`) | Master In Slave Out | SPI Bus 2 (VSPI) |
| MFRC522 | `RST` | `GPIO 22` (`D22`) | Reset | Hardware reset reader |
| MFRC522 | `3.3V` | `3V3` | Catu Daya | Wajib 3.3V, jangan hubungkan ke 5V |
| MFRC522 | `GND` | `GND` | Ground | Common ground |
| Buzzer Aktif | `+` | `GPIO 13` (`D13`) | Output Audio | `PIN_BUZZER = 13` |
| Buzzer Aktif | `-` | `GND` | Ground | Common ground |
| LED Onboard | Internal | `GPIO 2` (`D2`) | Indikator Visual | `PIN_LED = 2` |

---

## Struktur Direktori Proyek

~~~text
libratrack-system-/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/              # Dashboard, Student, Device, Visit, Report, Setting
│   │   ├── Api/                # Endpoint scan RFID IoT (/api/attendance/scan)
│   │   ├── Auth/               # Login & Logout Admin
│   │   └── PublicDisplayController.php
│   └── Models/                 # User, Student, Device, Visit
├── database/
│   ├── migrations/             # Skema tabel users, students, devices, visits
│   └── seeders/                # Seeder akun admin dan data awal
├── firmware/
│   └── esp32/
│       ├── config.example.py   # Template konfigurasi perangkat
│       ├── main.py             # Firmware MicroPython ESP32
│       └── README.md           # Dokumentasi teknis detail firmware
├── resources/
│   ├── css/                    # Styling utama dan animasi layar display
│   └── views/                  # Blade UI Admin, Auth, dan Display (/display)
├── routes/
│   ├── api.php                 # Routing endpoint IoT
│   └── web.php                 # Routing portal admin dan layar publik
└── tests/Feature/              # Pengujian otomatis API, Admin, dan Display
~~~

---

## Panduan Pemasangan & Menjalankan Sistem

### Prasyarat
- PHP >= 8.2 (dengan ekstensi `pdo_mysql` dan `mysqli` aktif di `php.ini`)
- Composer
- Node.js & NPM
- XAMPP (MySQL/MariaDB aktif pada port `3306`)
- Thonny IDE dan driver USB-to-Serial (CP2102 / CH340) untuk ESP32

### A. Instalasi Web & Database (Laravel + XAMPP)

1. **Clone repositori dan masuk ke direktori proyek:**
~~~bash
git clone <URL_REPOSITORI_GITHUB>
cd libratrack-system-
~~~

2. **Instal dependensi PHP dan frontend:**
~~~bash
composer install
npm install
npm run build
~~~

3. **Salin konfigurasi environment dan buat kunci aplikasi:**
~~~bash
cp .env.example .env
php artisan key:generate
~~~

4. **Buat database MySQL di XAMPP:**
   Jalankan MySQL pada XAMPP Control Panel, buka `http://localhost/phpmyadmin`, lalu buat database baru bernama **`libratrack`**.

5. **Sesuaikan konfigurasi database pada file `.env`:**
~~~env
APP_NAME=LibraTrack
APP_TIMEZONE=Asia/Jakarta

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=libratrack
DB_USERNAME=root
DB_PASSWORD=
~~~

6. **Jalankan migrasi dan seeder:**
~~~bash
php artisan config:clear
php artisan migrate:fresh --seed
~~~

7. **Akun Administrator Default (hasil seeder):**
   - **URL Login:** `http://127.0.0.1:8000/login`
   - **Email:** `admin@libratrack.ac.id`
   - **Kata Sandi:** `password`

### B. Konfigurasi Jaringan LAN & Firewall Server

Agar ESP32 dapat mengirim data ke server Laravel melalui Wi-Fi lokal:

1. Pastikan laptop server dan ESP32 terhubung ke jaringan **Wi-Fi 2.4 GHz** yang sama (router 2.4 GHz atau hotspot seluler mode 2.4 GHz).
2. Cek IPv4 Wi-Fi laptop:
   - Windows: jalankan `ipconfig`, catat `IPv4 Address` pada bagian **Wireless LAN adapter Wi-Fi** (contoh: `192.168.1.8`).
   - Linux: jalankan `hostname -I`.
3. Khusus Windows, izinkan port `8000` di Windows Defender Firewall (jalankan di PowerShell Administrator):
~~~powershell
New-NetFirewallRule -DisplayName "LibraTrack Laravel 8000" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
~~~
4. Jalankan server Laravel pada semua interface jaringan:
~~~bash
php artisan serve --host=0.0.0.0 --port=8000
~~~

### C. Instalasi Firmware ke ESP32 (Thonny IDE)

1. Login ke portal admin -> menu **Perangkat RFID** -> klik **Tambah Perangkat** (misalnya kode `RFID-001`) -> salin **Device Token** (`lt_...`) yang muncul.
2. Hubungkan ESP32 ke laptop, buka **Thonny IDE**, lalu pilih interpreter **MicroPython (ESP32)** pada port COM yang aktif.
3. Pastikan file driver **`mfrc522.py`** sudah tersimpan di root **MicroPython device**.
4. Salin `firmware/esp32/config.example.py`, ubah nilai `WIFI_SSID`, `WIFI_PASSWORD`, `API_URL` (menggunakan IPv4 LAN laptop), `DEVICE_CODE`, `DEVICE_TOKEN`, serta `PIN_BUZZER = 13`, lalu simpan ke **MicroPython device** sebagai **`config.py`**.
5. Buka `firmware/esp32/main.py` dan simpan ke **MicroPython device** sebagai **`main.py`**.
6. Tekan **Stop/Restart** di Thonny atau tombol **EN/RST** pada board ESP32.
7. Buka **`http://127.0.0.1:8000/display`** di browser, daftarkan UID kartu mahasiswa melalui menu **Mahasiswa**, lalu tempelkan kartu pada sensor MFRC522.

> Detail konfigurasi lanjutan firmware tersedia di [`firmware/esp32/README.md`](firmware/esp32/README.md).

---

## Spesifikasi REST API IoT

- **Endpoint:** `POST /api/attendance/scan`
- **Headers:**
  - `Content-Type: application/json`
  - `Accept: application/json`
  - `Authorization: Bearer <DEVICE_TOKEN>`
- **Body JSON:**
~~~json
{
  "uid": "85:94:22:06",
  "device_code": "RFID-001"
}
~~~

### Kode Respons & Pola Indikator Perangkat

| Kode HTTP | Kondisi | Umpan Balik Buzzer & LED |
| :--- | :--- | :--- |
| `201 Created` | Kunjungan valid berhasil disimpan | 1x bunyi/kedip jelas (`250 ms`) |
| `409 Conflict` | Tap ganda dalam masa *cooldown* 30 detik | 2x bunyi/kedip pendek (`70 ms`) |
| `404 Not Found` | UID kartu atau kode perangkat tidak terdaftar | 1x bunyi/kedip panjang (`420 ms`) |
| `403 Forbidden` | Mahasiswa atau perangkat berstatus nonaktif | 1x bunyi/kedip panjang (`420 ms`) |
| `401 Unauthorized` | Token autentikasi perangkat tidak valid | 1x bunyi/kedip panjang (`420 ms`) |
| `429 Too Many Requests` | Melebihi batas permintaan per menit | 1x bunyi/kedip panjang (`420 ms`) |

---

## Pengujian Sistem

### Pengujian Otomatis Backend & Web
~~~bash
php artisan test
~~~

### Pengujian Endpoint API Tanpa Hardware (`curl`)
~~~bash
curl -X POST http://127.0.0.1:8000/api/attendance/scan \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_DARI_DASHBOARD" \
  -d '{"uid":"85:94:22:06","device_code":"RFID-001"}'
~~~

---

## Troubleshooting Singkat

- **`could not find driver` saat migrasi MySQL:** Aktifkan baris `extension=pdo_mysql` dan `extension=mysqli` pada file `php.ini` yang digunakan PHP CLI, lalu restart terminal dan `php artisan serve`.
- **ESP32 gagal terhubung ke Wi-Fi:** Pastikan SSID menggunakan pita **2.4 GHz** (bukan jaringan 5 GHz) dan kata sandi sesuai.
- **Request dari ESP32 timeout:** Pastikan server berjalan dengan `--host=0.0.0.0 --port=8000`, IP pada `API_URL` cocok dengan hasil `ipconfig` terbaru, dan port `8000` diizinkan di Windows Firewall.
- **Login admin gagal setelah `git clone`:** Jalankan `php artisan db:seed` karena data database lokal tidak ikut tersalin saat clone repositori.

---

## Kebijakan Keamanan

- File `.env` dan `firmware/esp32/config.py` menyimpan kredensial lokal dan sudah dikecualikan melalui `.gitignore`. Jangan mengunggah kedua file tersebut ke repositori publik.
- Token perangkat disimpan di database dalam bentuk hash SHA-256. Gunakan fitur **Reset Token** di menu **Perangkat RFID** apabila perangkat dipindahkan atau token diduga bocor.
