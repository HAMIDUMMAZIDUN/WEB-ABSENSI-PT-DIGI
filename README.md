# Sistem Absensi Magang Berbasis IoT (ESP32 & RFID) 

![Laravel](https://img.shields.io/badge/Backend-Laravel-red?style=for-the-badge&logo=laravel)
![ESP32](https://img.shields.io/badge/Hardware-ESP32-blue?style=for-the-badge&logo=espressif)
![RFID](https://img.shields.io/badge/Sensor-RFID_RC522-green?style=for-the-badge)
![Team](https://img.shields.io/badge/Team-Solid-orange?style=for-the-badge)

Sistem Absensi Karyawan/Magang yang terintegrasi dengan perangkat keras (IoT). Sistem ini menggantikan absen manual atau fingerprint dengan **Kartu RFID (e-KTP / Kartu Pelajar)** yang lebih cepat, akurat, dan terpusat ke database server.

##  Tim Pengembang (Developers)

Project ini dikembangkan oleh tim solid yang terdiri dari:

| Nama | Role / Peran |
| :--- | :--- |
| **Hamid Abdul Aziz** | **Lead Developer & IoT Engineer** (Integrasi ESP32 & Laravel) |
| **Mutiara Fatiha** | **System Analyst & UI/UX** (Analisis Sistem & Desain Antarmuka) |
| **Zaky Afriliansyah** | **Backend Support & Database** (Manajemen Database MySQL) |

##  Fitur Unggulan
- **Tap-to-Absen:** Cukup tempelkan kartu ke alat, data absen langsung masuk ke server.
- **Real-time Log:** Data kehadiran muncul detik itu juga di dashboard admin.
- **Indikator Status:** - ✅ **Bunyi Beep 1x:** Absen Berhasil (Masuk/Pulang).
  - ❌ **Bunyi Beep Panjang:** Kartu Tidak Terdaftar / Gagal Konek.

##  Komponen Hardware (IoT)

Sistem ini menggunakan mikrokontroler ESP32 yang terhubung ke jaringan Wi-Fi untuk mengirim data UID kartu ke server Laravel.

1. **Microcontroller:** ESP32 (Wi-Fi Built-in).
2. **Reader:** RFID MFRC522.
3. **Output:** Buzzer (Suara) & LED (Indikator).
4. **Power:** Kabel Micro USB.

**Wiring Diagram (Rangkaian):**


##  Stack Software
- **Web Dashboard:** Laravel (PHP).
- **Database:** MySQL.
- **Firmware:** Arduino IDE (C++).
- **Komunikasi:** HTTP Request (POST) / MQTT.

##  Cara Instalasi

### A. Sisi Web (Server)
1. Clone repo ini.
2. `composer install` & `php artisan migrate`.
3. Pastikan laptop/server satu jaringan (Wi-Fi) dengan ESP32.

### B. Sisi Hardware (ESP32)
1. Buka file `.ino` di folder `/arduino`.
2. Ubah SSID & Password Wi-Fi.
3. Upload kodingan ke ESP32.

---
*© 2026 Tim Pengembang Absensi Magang IoT*

