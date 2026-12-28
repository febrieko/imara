# Log Progres Pengembangan — IMARA
*"Kelola Masjid, Makmurkan Umat."*  
**Studi Kasus Awal:** Masjid Al-Falah Gadang, Kota Malang  
**Terakhir Diperbarui:** 28 Desember 2026

---

## 1. Status Progres Hari Ini (Selesai)

- [x] **Dokumen Desain & Arsitektur Sistem** (`desain_pengembangan_aplikasi_masjid.md`)
  - Prinsip syariat (*Fund Segregation*, Akad Jelas Bebas Gharar, Privasi *Hifdzul 'Irdh* untuk Mustahik & Musafir).
  - Pembagian peran lengkap (Takmir, Marbot/Petugas Jaga 24 Jam, Khatib/Imam, Donatur, Mustahik, Tamu/Musafir 24 Jam).
  - Modul **Display Digital TV Masjid (Smart Signage 16:9)** & **Live Kajian**.
  - Modul **Masjid Al-Falah Ramah Musafir 24 Jam** (OCR foto identitas + foto wajah + arsip laporan keamanan).
- [x] **Mockup Interaktif UI/UX** (`mockup/index.html`, `mockup/styles.css`, `mockup/app.js`)
  - Tab **Display TV Masjid (16:9)** dengan simulasi *Mode Normal*, *Iqomah*, *Khusyuk*, dan *Live Kajian*.
  - Tab **Dashboard Takmir** dilengkapi **3 opsi desain profesional** untuk dipilih bersama takmir:
    - **Opsi A:** *Executive Emerald* (Klasik Islami Modern, sidebar hijau zamrud & emas)
    - **Opsi B:** *Clean Modern SaaS* (Minimalis, top-nav, Bento Grid, filter mutasi per pos dana)
    - **Opsi C:** *Command Center Dark* (Mode gelap elegan untuk pemantauan operasional 24 jam)
  - Tab **Portal Donatur & Integrasi Website** (Ikrar Akad, transparansi biaya QRIS, Kalkulator Zakat, E-Receipt, *Impact Report* agregat).
  - Tab **PWA Operasional** (Marbot, Khatib/Imam, Mustahik Kupon QR).
  - Tab **Ramah Musafir 24 Jam** (Simulasi scan OCR e-KTP/SIM, foto wajah, *check-in/check-out*, pencarian & pratinjau ekspor laporan).
- [x] **Keputusan Desain Dashboard Takmir:** Disepakati memilih **Opsi A · Executive Emerald** (sidebar hijau zamrud tua dengan aksen emas lembut, 4 kartu pos dana terpisah dengan progres, grafik arus kas pekanan, dan nuansa institusi Islami modern).
- [x] **Keputusan Tech Stack Final (100% Laragon & cPanel-Ready)**
  - **Backend & DB:** Laravel (PHP 8.2/8.3+) + MySQL/MariaDB.
  - **OCR KTP Lokal:** *Client-Side OCR* (`Tesseract.js` + Canvas *preprocessing*, berkas model di-host lokal di cPanel, beban CPU server 0%, 100% privat).
  - **Penyimpanan Foto KTP & Wajah:** Folder privat di luar `public_html` (`storage/app/private/musafir/{masjid_id}/`), enkripsi AES-256 + *Audit Log*.
  - **Sinkronisasi Display TV & Penjadwalan:** *Smart Polling* ringan (ETag/`version_hash`) + Cron Job bawaan cPanel.
- [x] **Skema Database (ERD) Multi-Tenant** (`skema_database_erd.md`)
  - 14 tabel inti berbasis `masjid_id` lengkap dengan aturan kunci syariat, enkripsi data sensitif, dan *composite index* untuk Laravel Migration.

---

## 2. Agenda Diskusi Berikutnya / Persiapan Implementasi

1. ~~**Pilihan Desain Dashboard Takmir:**~~ **Selesai — Opsi A · Executive Emerald.**
2. **Penentuan Prioritas Fitur MVP Tahap 1:** Modul mana yang akan diluncurkan lebih dulu untuk uji coba di Masjid Al-Falah Gadang (misal: Keuangan 4 Pos Dana + Laporan Jumat, Display TV 16:9, dan Pencatatan Musafir 24 Jam).
3. **Konfirmasi Kesiapan Hosting cPanel:** Cek versi PHP (minimal 8.2), akses Cron Job, dan subdomain/path untuk aplikasi serta Kiosk Display TV.

---

## 3. Progres Implementasi Laravel (Sudah Berjalan)

- [x] Inisialisasi proyek **Laravel 13** (PHP 8.3.33 Laragon) di `c:\laragon\www\masjid` tanpa menghapus dokumen & mockup.
- [x] Implementasi **4 file *database migrations* (14 tabel *multi-tenant*)** dari `skema_database_erd.md` + `Trait BelongsToMasjid` Global Scope + 8 Eloquent Models + `MasjidAlFalahSeeder` (sudah dimigrasi & *seeded* sukses).
- [x] Implementasi **Dashboard Takmir Opsi A · Executive Emerald** (`/takmir`) dengan 4 Pos Dana terpisah (*Fund Segregation*), form **Catat Transaksi** (dengan kunci syariat: menolak penarikan pokok dana Wakaf & menjaga saldo), tombol **Toggle Live Kajian**, grafik arus masuk *real-time*, dan halaman **Laporan Jumat Otomatis** (`/takmir/laporan-jumat`).
- [x] Implementasi **Modul Masjid Ramah Musafir 24 Jam** (`/takmir/musafir`) dengan **Client-Side OCR (`Tesseract.js` + Canvas)**, kamera & unggah foto KTP/wajah terenkripsi **AES-256** di `storage/app/private/musafir/`, pencarian, *check-out*, dan laporan agregat/detail teraudit (`/takmir/musafir/laporan`).
- [x] Implementasi **Modul Display Digital TV Masjid (16:9)** (`/display/al-falah-gadang`) dengan jadwal sholat, *countdown*, *carousel* saldo 4 pos dana & layanan musafir, **Smart Polling** (`/api/display/al-falah-gadang/state`), dan **Offline-First** (`public/sw-display.js` + `localStorage`).
- [x] Implementasi **Autentikasi Login & Role Middleware** (`/login`, `EnsureUserHasRole`, akun Takmir/Marbot/Khatib) serta migrasi penuh ke **MySQL Laragon (`masjid_terpadu`)**.
- [x] Implementasi **Pengaturan Identitas Masjid** (`/takmir/identitas` — logo, QRIS, rekening, kontak, koordinat GPS, koreksi Hijriah, *running text*, tersinkronisasi ke Kop Laporan Jumat, Sidebar & Display TV).
- [x] Implementasi **Unggah Foto Pengurus & Aset Barang** (`/takmir/master`, kompresi *client-side* di browser & penyimpanan cPanel-ready di `public/uploads/`).
- [x] Implementasi **Koreksi Transaksi (Jurnal Pembalik Amanah)** di Dashboard Takmir lengkap dengan alasan koreksi & pencatatan di `audit_logs`.
- [x] Implementasi **Manajemen Akun Pengguna & Peran** (`/takmir/akun` — tambah akun, ubah peran, aktif/nonaktif, dan reset kata sandi).

