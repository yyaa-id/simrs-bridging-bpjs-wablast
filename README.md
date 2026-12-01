# 🏥 Sistem Monitoring Antrean Online, Bridging BPJS & WhatsApp Blast — RSU Queen Latifa

Aplikasi web berbasis **Laravel 9** yang dirancang untuk memantau integrasi (*bridging*) antrean JKN/BPJS Kesehatan secara *real-time*, mengelola audit payload JSON, serta mengotomatisasi pengingat jadwal dan pemantauan kedatangan pasien melalui **WhatsApp Blast** pada dua unit rumah sakit:
1. **RSU Queen Latifa Yogyakarta**
2. **RSU Queen Latifa Kulon Progo**

---

## 🛠️ Tech Stack, Framework & Tools yang Digunakan

| Kategori | Teknologi / Library | Versi / Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | **Laravel Framework** | `v9.52.x` (PHP MVC Architecture) |
| **Bahasa Pemrograman** | **PHP** | `PHP >= 8.1` (Diuji & berjalan stabil pada `PHP 8.3.23`) |
| **Database** | **MySQL / MariaDB** | Relasional Database (`db_antrian_rs`) |
| **Frontend & UI** | **Blade Template, Bootstrap 5, CSS3** | `Bootstrap 5.3`, Custom Navy-Gold Enterprise Theme |
| **Visualisasi Grafik** | **Chart.js + DataLabels Plugin** | Grafik Batang & Grafik Lingkaran dinamis per tanggal |
| **Tabel & Pencarian** | **jQuery DataTables** | `v1.12.1` (Sticky Header, Search, Pagination, Date Filter) |
| **Export Laporan** | **Maatwebsite Excel** | Export data `Kode Booking` & `Task ID` ke format `.csv` / `.xlsx` |
| **HTTP Client & API** | **GuzzleHTTP** | Komunikasi REST API ke WhatsApp Gateway (Fonnte / Server Lokal) |
| **Keamanan & Auth** | **Laravel Auth + Custom Middleware (`admin.2fa`)** | Domain Whitelist (`@queenlatifa.id`), 2FA OTP 6-Digit, Rate Limiter, Audit Log |
| **Local Development** | **Laragon / PHP Built-in Server, Composer, Git** | Web server lokal, manajemen paket PHP, dan version control |

---

## ✨ Fitur Utama Sistem

### 1. Dashboard Analitik Multi-Cabang
- **Kartu KPI Akumulasi:** Menampilkan total keseluruhan transaksi **Kode Booking**, **Rekap Kode Booking**, **Task ID**, dan **Rekap Task ID** untuk masing-masing unit rumah sakit (Yogyakarta & Kulon Progo).
- **Visualisasi Grafik Dinamis:** Grafik Batang (*Bar Chart*) perbandingan transaksi harian dan Grafik Lingkaran (*Doughnut Chart*) proporsi harian lengkap dengan angka aktual dan persentase otomatis sesuai tanggal filter yang dipilih.
- **Narasi Ringkasan Operasional:** Penjelasan otomatis di bawah grafik untuk memudahkan petugas IT dan manajemen membaca perbandingan performa harian.

### 2. Monitoring Log Bridging BPJS & Audit Payload JSON
- **Pemantauan Kode Booking & Task ID (Tahap 1–5):** Melacak alur pelayanan pasien mulai dari pendaftaran admisi (Task 1–2), pemeriksaan poli dokter (Task 3–4), hingga pelayanan farmasi (Task 5).
- **Tabel Enterprise (*Fixed Header & Pagination*):** Header tabel terkunci saat di-scroll, pencarian cepat (*DataTables*), filter rentang tanggal, pemformatan *Request & Response JSON*, serta fitur **Export CSV/Excel**.
- **Rekap & Evaluasi Kasus:** Menyaring log transaksi dengan status respons selain `200 OK` untuk keperluan audit dan pengiriman ulang (*Auto-Retry*).

### 3. Layanan Pasien: WhatsApp Blast & Monitoring Kedatangan
- **Halaman Pengiriman Notifikasi (`/wablast`):** Formulir pengiriman pesan pengingat jadwal pemeriksaan dengan pratinjau gelembung chat WhatsApp secara *real-time*.
- **Halaman Riwayat & Monitoring Terpisah (`/wablast/riwayat`):**
  - **Reminder H-5 Menit:** Mengirimkan pengingat mendesak 5 menit sebelum jadwal periksa dimulai.
  - **Konfirmasi Kehadiran:** Mencatat waktu *check-in* pasien secara akurat.
  - **Eskalasi Keterlambatan Pasien:** Pilihan tindakan SOP pelayanan (*Geser ke Akhir Sesi Antrean Poli*, *Jadwalkan Ulang ke Sesi Berikutnya*, atau *Pembatalan Otomatis No-Show*). Jika pasien digeser atau dijadwalkan ulang, sistem **otomatis membuat baris riwayat antrean baru** pada jam pengganti agar kehadiran pasien tetap terpantau demi keselamatan pasien dan akuntabilitas rekap RS.

### 4. Keamanan Akses Tingkat Rumah Sakit
- **Akses Tertutup Domain Resmi:** Tanpa halaman registrasi publik; hanya akun terotorisasi dengan domain resmi `@queenlatifa.id` dan status aktif yang diizinkan masuk.
- **Autentikasi 2 Faktor (2FA OTP 6-Digit):** Wajib memasukkan kode OTP 6-digit (masa berlaku 5 menit) setelah verifikasi email dan kata sandi.
- **Proteksi Brute-Force & Jejak Audit (`admin_audit_logs`):** Pembatasan percobaan gagal login (*Rate Limiter* maksimal 5x percobaan) serta pencatatan otomatis setiap aktivitas masuk, keluar, kegagalan autentikasi, alamat IP, dan perangkat petugas di menu **Keamanan & Audit** (`/security-settings`).

---

## 🔄 Arsitektur Integrasi Dunia Nyata (SIMRS & BPJS Kesehatan)

Pada lingkungan produksi rumah sakit, data pada dashboard ini terisi secara otomatis melalui alur *middleware* berikut:
1. **Pendaftaran Pasien (Mobile JKN / APM / Loket Admisi SIMRS):**
   - Saat pasien mengambil nomor antrean, SIMRS memanggil Web Service Antrean BPJS (`antrean/add`).
   - Payload *request* dan *response* JSON otomatis tersimpan ke tabel `data_kodebooking` / `qlkp_data_kodebooking`, sekaligus memicu pembuatan antrean pengingat pada tabel `wa_blast_logs`.
2. **Pelacakan Tahapan Pelayanan (`Task ID 1–5`):**
   - Setiap perpindahan status pasien di SIMRS (Admisi → Poli → Farmasi) mengirimkan pembaruan timestamp ke endpoint BPJS (`antrean/updatewaktu`) dan mencatatnya ke tabel `data_taskids` / `qlkp_data_taskids`.
3. **Evaluasi & Tindak Lanjut:**
   - Transaksi yang gagal terhubung ke server BPJS otomatis ditandai untuk ditinjau pada menu **Rekap Booking** dan **Rekap Task ID**.

---

## 🗄️ Struktur Tabel Database Utama

- `users`: Menyimpan data administrator resmi (`@queenlatifa.id`), role, nomor WhatsApp OTP, status aktif, dan kode OTP 2FA.
- `admin_audit_logs`: Menyimpan jejak audit keamanan (login berhasil, OTP terkirim, domain ditolak, gagal sandi, perubahan profil, dan logout).
- `data_kodebooking` & `qlkp_data_kodebooking`: Log transaksi bridging kode booking unit Yogyakarta dan Kulon Progo.
- `data_taskids` & `qlkp_data_taskids`: Log transaksi bridging Task ID (Tahap 1–5) unit Yogyakarta dan Kulon Progo.
- `wa_blast_logs`: Riwayat pengiriman notifikasi WhatsApp, status kehadiran pasien, jumlah reminder H-5 menit, serta catatan penjadwalan ulang keterlambatan.

---

## 🚀 Langkah-Langkah Instalasi & Menjalankan Web dari Awal

Ikuti urutan langkah berikut secara berurutan agar aplikasi berjalan tanpa kendala:

### Langkah 1: Clone Repository dari GitHub
Buka terminal (CMD / PowerShell / Git Bash), arahkan ke folder kerja Anda (misal `D:\laragon\www` atau folder proyek pilihan), lalu jalankan:
```bash
git clone [https://github.com/USERNAME_KAMU/NAMA_REPO_KAMU.git](https://github.com/USERNAME_KAMU/NAMA_REPO_KAMU.git)
cd Bridging_BPJS