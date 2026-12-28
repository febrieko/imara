# IMARA — Desain Pengembangan Aplikasi Manajemen Masjid Terpadu
*"Kelola Masjid, Makmurkan Umat."*  
*(Berasal dari kata **Imarah**: memakmurkan dan menghidupkan masjid melalui pengelolaan yang baik · Berbasis Prinsip Syariat Islam & Arsitektur Multi-Tenant)*

**Studi Kasus Awal:** Masjid Al Falah Gadang (`https://www.masjidalfalahgadang.com/`)  
**Tujuan:** Membangun ekosistem operasional digital **IMARA** yang terintegrasi dengan website masjid, mudah digunakan oleh seluruh pemangku kepentingan, sesuai syariat Islam, dan siap digunakan oleh masjid lain (*multi-tenant*).

---

## 1. Prinsip Dasar Syariat dalam Arsitektur Sistem

Dalam manajemen masjid, ketentuan fiqih muamalah, amanah, dan transparansi **wajib** diterjemahkan langsung ke dalam desain database dan alur aplikasi:

* **Pemisahan Pos Dana (*Fund Segregation*):** Dana di sistem akuntansi/database tidak boleh dicampur dalam satu saldo besar. Wajib dipisahkan menjadi:
  * **Kas Operasional / Infaq Umum:** Listrik, air, kebersihan, honor marbot, dan pemeliharaan/renovasi.
  * **Dana Zakat (Fitrah & Maal):** Hanya boleh disalurkan kepada 8 *asnaf* (fakir, miskin, amil, mualaf, riqab, gharimin, fisabilillah, ibnu sabil).
  * **Dana Wakaf:** Pokok aset harus abadi atau dikelola produktif; yang disalurkan hanya manfaat/hasilnya.
  * **Dana Sosial / Khusus:** Santunan yatim, qurban, tanggap bencana, dan program tematik lainnya.
* **Akad yang Jelas & Bebas Gharar:** Saat donatur berdonasi secara digital (QRIS/transfer), sistem harus menampilkan akad yang tegas (misal: *"Zakat Maal"* atau *"Infaq Operasional"*). Jika terdapat biaya admin *payment gateway*, sistem wajib menampilkannya secara transparan (dipotong dari donasi atau ditanggung donatur).
* **Menjaga Martabat & Privasi Data (*Hifdzul 'Irdh*):** Data *mustahik* (penerima zakat/santunan) serta **data identitas & foto wajah musafir** wajib diprivasi dan dienkripsi (akses terbatas hanya untuk takmir/petugas berwenang). Laporan publik di website maupun layar display cukup menampilkan data agregat (contoh: *"Tersalurkan kepada 25 kepala keluarga di wilayah RW 03"* atau *"128 musafir telah singgah bulan ini"*), **bukan** daftar nama, NIK, atau foto pribadi.

---

## 2. Pembagian Peran & Fitur Utama

| Peran | Fokus Kebutuhan | Fitur Utama |
| :--- | :--- | :--- |
| **Takmir (Admin / Pengelola)** | Amanah, efisiensi & pelaporan cepat | Pencatatan kas masuk/keluar per pos dana, verifikasi data *mustahik*, manajemen aset/inventaris, pemantauan & ekspor **laporan riwayat musafir 24 jam**, serta generator **laporan Jumat otomatis** (ekspor PDF/gambar & tayang otomatis ke website). |
| **Marbot / Petugas Jaga 24 Jam** | Operasional harian, keamanan & layanan tamu | *Checklist* harian kebersihan/fasilitas (tempat wudhu, karpet, *sound system*), fitur lapor kerusakan aset disertai foto ke takmir, jadwal piket, serta pendampingan *check-in/check-out* musafir. |
| **Khatib / Imam / Ustadz** | Penjadwalan & dokumentasi dakwah | Kalender jadwal khutbah/imam/kajian, pengingat otomatis (H-3 & H-1 via WhatsApp/notifikasi), unggah ringkasan materi khutbah, serta pencatatan transport/*ujroh* yang transparan. |
| **Donatur (Muzakki / Muhsinin)** | Kepercayaan & kemudahan | Pilihan pos donasi dengan akad jelas, **kalkulator zakat** (maal/profesi/fitrah), bukti donasi digital otomatis (*e-receipt*), riwayat donasi pribadi, dan laporan penyaluran (*impact report*). |
| **Penerima Manfaat (Mustahik)** | Akses mudah & terjaga privasinya | Formulir pengajuan bantuan/santunan secara privat, status verifikasi takmir, serta notifikasi jadwal/kupon pengambilan bantuan (menggunakan QR Code agar antrean tertib). |
| **Tamu / Musafir (Layanan 24 Jam)** | Registrasi cepat saat singgah/menginap | Pendaftaran mandiri (via kios tablet/QR di serambi) atau dibantu petugas menggunakan **foto identitas (OCR otomatis)** dan **foto wajah**, serta pencatatan waktu singgah/menginap. |

---

## 3. Modul Display Digital Masjid (*Smart Signage*) & Live Kajian

Layar TV/monitor di area masjid dirancang agar sinkron otomatis dengan data operasional takmir dan website, serta memiliki mode **otomatis berubah sesuai konteks waktu** (*context-aware*).

### Fitur Utama Layar Display
* **Jam Digital & Jadwal Sholat Otomatis:** Menampilkan jam utama (sesuai zona waktu lokal), tanggal Masehi, dan **tanggal Hijriah** (dengan opsi koreksi ±1 hari manual). Perhitungan jadwal sholat mengacu pada koordinat GPS masing-masing masjid dan standar resmi (misal Kemenag RI).
* **Hitung Mundur Adzan, Iqomah & Layar Tenang (*Khusyuk Mode*):**
  * Notifikasi visual lembut menjelang waktu adzan.
  * *Countdown* iqomah dengan durasi yang dapat diatur per waktu sholat.
  * **Saat sholat berlangsung:** Layar otomatis meredup/gelap (*blank screen* atau teks statis pengingat merapatkan shaf dan menonaktifkan nada dering HP) agar tidak mengganggu kekhusyukan jamaah.
* **Agenda & Informasi Masjid:** *Carousel* (slide bergantian) otomatis untuk poster kajian rutin, jadwal khatib/imam Jumat, program sosial, dan ringkasan saldo kas per pos dana. Dilengkapi *running text* di bagian bawah untuk pengumuman singkat, doa, atau kutipan hadits.
* **Integrasi *Live* Kajian:**
  * **Layar Display Masjid:** Saat takmir mengaktifkan tombol *"Mulai Kajian / Live"*, layar display di serambi/lantai lain otomatis memutar *feed* kajian (dari kamera lokal via HDMI/RTSP atau *embed* YouTube Live).
  * **Website Masjid:** Otomatis menampilkan indikator **"LIVE SEKARANG"** di halaman utama dan memutar siaran yang sama.

### Prinsip UI/UX Sesuai Adab Masjid
* **Visual Tenang & Kontras Tinggi:** Menghindari animasi berkedip atau warna mencolok. Menggunakan palet warna tenang (hijau tua, emas lembut, krem, atau *dark mode*).
* **Tata Letak *Split-Screen*:** Area utama menampilkan slide informasi atau *live* kajian; area samping/bawah menampilkan jam besar beserta kotak 6 waktu sholat (Subuh, Syuruq, Dzuhur, Ashar, Maghrib, Isya); baris paling bawah menampilkan *running text*.

---

## 4. Modul Layanan "Masjid Ramah Musafir 24 Jam" (Buku Tamu Digital & OCR Identitas)

Sebagai dukungan terhadap program unggulan **Masjid Al-Falah Ramah Musafir (Buka 24 Jam)** bagi musafir yang singgah untuk beribadah, beristirahat, maupun menginap, sistem menyediakan modul pencatatan tamu musafir yang cepat, tertib, dan akuntabel.

### Alur & Fitur Utama
* **Foto Identitas & Pembacaan Otomatis (OCR KTP/SIM/Paspor):**
  * Petugas jaga/marbot (atau musafir melalui perangkat kios registrasi 24 jam) memotret kartu identitas resmi (e-KTP, SIM, atau Paspor).
  * Sistem secara otomatis memindai dan mengekstrak biodata detail dari foto identitas menggunakan teknologi **OCR (*Optical Character Recognition*)**: NIK/No. Identitas, Nama Lengkap, Tempat & Tanggal Lahir, Jenis Kelamin, Alamat Asal (Kota/Provinsi), dan Pekerjaan/Status.
  * Petugas/musafir cukup melakukan konfirmasi singkat jika ada koreksi huruf, sehingga proses registrasi selesai dalam hitungan detik tanpa mengetik manual.
* **Pengambilan Foto Wajah (*Live Face Capture*):**
  * Sistem mengambil foto wajah langsung musafir saat *check-in* untuk verifikasi kesesuaian dengan kartu identitas serta dokumentasi keamanan masjid.
* **Pencatatan Kunjungan (*Check-In* & *Check-Out*):**
  * Mencatat waktu tiba (*check-in*), tujuan singgah (istirahat singkat / menginap), kota asal & tujuan perjalanan, nomor HP aktif (opsional/darurat), nomor loker/area istirahat (jika ada), serta waktu berangkat (*check-out*).
  * Jika musafir yang sama pernah singgah sebelumnya, sistem dapat mengenali riwayat kunjungan secara otomatis agar registrasi berikutnya lebih cepat.
* **Pelaporan & Arsip Keamanan:**
  * **Laporan Periodik untuk Takmir & Donatur:** Statistik jumlah musafir harian/bulanan, sebaran kota asal, serta rasio singgah vs. menginap untuk evaluasi program dan pertanggungjawaban kepada donatur layanan musafir.
  * **Pencarian Cepat & Ekspor Laporan Resmi:** Jika sewaktu-waktu diperlukan laporan khusus (misalnya koordinasi keamanan dengan RT/RW atau pihak berwajib, atau pelacakan barang tertinggal), takmir dapat mencari data berdasarkan tanggal, nama, NIK, atau kota asal dan mengekspornya ke format PDF/Excel secara teraudit.
* **Keamanan & Privasi Data Pribadi:**
  * Berkas foto identitas dan foto wajah disimpan dalam penyimpanan terenkripsi (*private storage*) dengan kontrol akses berbasis peran (*role-based access*) dan *audit log* setiap kali data dibuka oleh admin.
  * Data publik (di website/display TV) **hanya** menampilkan angka agregat layanan (misal: *"Total musafir yang dilayani bulan ini: 142 orang"*).

---

## 5. Modul Tambahan yang Sudah Dikembangkan (Implementasi Laravel)

Selain modul inti di atas, sistem telah dilengkapi modul operasional berikut agar siap digunakan langsung oleh pengurus Masjid Al Falah Gadang:

* **Wizard Pencatatan Transaksi Ramah Tablet (4 Langkah) & Koreksi Jurnal Pembalik:**
  * Pencatatan kas masuk/keluar mengalir 4 tahap melalui *Slide-Over Drawer* (`Pos & Jenis` → `Nominal` → `Detail` → `Konfirmasi`).
  * **Koreksi Transaksi (Jurnal Pembalik Amanah):** Transaksi yang salah input tidak dihapus atau diedit langsung, melainkan dibuatkan jurnal pembalik dengan alasan wajib, menyesuaikan saldo secara atomik (`DB::transaction` + `lockForUpdate`), dan tercatat di `audit_logs`.
* **Master Kategori & Jenis Pengeluaran Dinamis:** Ketua Takmir dapat menambah jenis dan kolom detail wajib per kategori (contoh: *Listrik PLN* wajib mengisi *Nomor Pelanggan* dan *Bulan Tagihan*).
* **Data Master Masjid (Terhubung Otomatis ke Transaksi + Foto):**
  * **ID Pelanggan Utilitas:** Nomor pelanggan tetap Listrik PLN, Air PDAM, dan Internet/WiFi otomatis muncul di form pengeluaran.
  * **Pengurus, Marbot & Khatib:** Lengkap dengan unggah foto (otomatis dikompres di browser, disimpan di `public/uploads/pengurus/`).
  * **Aset & Inventaris Barang Masjid:** Lengkap dengan foto barang, lokasi, jumlah, dan status kondisi (*Baik / Perlu Perbaikan / Rusak*).
* **Program Masjid Dinamis:** Ketua Takmir dapat menambah, mengubah nama, dan mengaktifkan/menonaktifkan program (seperti *Makan Siang Gratis*, *Buka Bersama Gratis*, *Layanan Musafir 24 Jam*). Program yang sudah memiliki transaksi **terkunci tidak dapat dihapus**.
* **Donasi Natura (Makanan, Minuman & Sayur/Bahan Masakan):** Buku pencatatan non-tunai tersendiri (*Papan Kanban 3 Kolom*: `Diterima` → `Diolah di Dapur` → `Disalurkan`) yang terpisah dari saldo kas uang dan otomatis masuk ke bagian C pada **Laporan Jumat**.
* **Identitas Masjid & Manajemen Akun Pengguna:** Pengaturan profil masjid (logo, QRIS, rekening, koordinat GPS, *running text* TV) serta manajemen akun pengguna per peran (tambah akun, ubah peran, aktif/nonaktif, dan reset kata sandi).

---

## 6. Strategi Integrasi, Tech Stack & Arsitektur Teknis

### Pilihan Tech Stack & Desain Final (100% Kompatibel Laragon & Hosting cPanel)
* **Backend & Core Sistem:** **Laravel 13 (PHP 8.3+)** dengan database **MySQL / MariaDB** (`masjid_terpadu`) untuk transaksi akuntansi syariah (*ACID*).
* **Desain Antarmuka (Sakinah UI v2):** Sistem desain *Sakinah UI* (`public/css/sakinah.css`) beraksen lengkung mihrab, tipografi *Fraunces* + *Manrope* + *Amiri*, mendukung **Mode Terang & Mode Gelap**, serta halaman login bersih yang hanya menampilkan **Logo Masjid & Nama Masjid**.
* **Sinkronisasi Display TV (Ramah cPanel):** **Smart Polling ringan (`version_hash`)** setiap 12 detik ke `/api/display/{slug}/state` + *Service Worker* (`public/sw-display.js`) untuk *offline-first*.
* **Penjadwalan Otomatis:** **Cron Job bawaan cPanel** (`php artisan schedule:run`).
* **OCR Identitas Lokal (*Client-Side* — 100% Jalan di cPanel):** **Tesseract.js (WebAssembly) + HTML5 Canvas *preprocessing*** langsung di browser perangkat kios/HP petugas (beban CPU server = **0%**).
* **Penyimpanan Foto:**
  * **Data Sensitif (Foto e-KTP & Wajah Musafir):** Disimpan di direktori privat di luar `public/` (`storage/app/private/musafir/{masjid_id}/`) terenkripsi **AES-256** dengan *audit log*.
  * **Data Publik (Logo Masjid, QRIS, Foto Pengurus, Foto Aset):** Disimpan di `public/uploads/...` agar langsung jalan di cPanel tanpa perlu `php artisan storage:link`.

### Strategi Arsitektur
1. **Integrasi Website yang Sudah Ada (`masjidalfalahgadang.com`):** Menggunakan pendekatan **REST API** atau **Embeddable JS Widget** agar setiap transaksi, jadwal, statistik agregat layanan musafir, atau status *live* kajian yang diinput takmir otomatis terbarui di website tanpa kerja ganda.
2. **Arsitektur *Multi-Tenant* Sejak Awal:** Setiap tabel utama di database (transaksi, jadwal, donatur, *mustahik*, **data tamu musafir**, pengaturan display) menyertakan kolom `id_masjid` (diterapkan otomatis via *Laravel Global Scope*). Satu sistem dapat melayani banyak masjid dengan data terisolasi penuh, lengkap dengan kustomisasi logo, rekening/QRIS, tema warna, dan aktivasi modul (termasuk modul Ramah Musafir 24 Jam).
3. **Akses Ringan (PWA / Web-App):** Aplikasi berbasis **Progressive Web App (PWA)** agar ringan di HP takmir senior, marbot/petugas jaga, maupun jamaah tanpa kewajiban instalasi aplikasi berat dari Play Store/App Store, serta mendukung akses kamera langsung untuk foto identitas (OCR) & foto wajah musafir.
4. **Display Berbasis *Kiosk URL* & *Offline-First*:** Setiap masjid memiliki URL display khusus (misal `display.aplikasi.com/al-falah-gadang`) yang dibuka layar penuh di Smart TV/Android TV Box/Mini PC. Memanfaatkan *Service Worker* dan *local storage* sehingga jam, jadwal sholat, dan slide tetap berjalan meski koneksi internet sempat terputus.

---

## 7. Daftar Akun Login & Akses Awal (Seeder)

> [!IMPORTANT]
> Segera ganti seluruh kata sandi bawaan melalui menu **🔐 Akun & Peran** (`/takmir/akun`) sebelum aplikasi digunakan secara online di hosting cPanel.

| Nama Pengguna | Peran (`role`) | Email Login | Kata Sandi Awal | Hak Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **Superadmin IMARA** | `superadmin` | `superadmin@imara.id` | `password123` | **Kelola Multi-Tenant:** Tambah masjid baru dari web, beralih kelola antar-masjid, serta seluruh akses takmir. |
| **H. Abdullah Syukur** | `takmir` | `takmir@masjidalfalahgadang.com` | `password123` | Akses penuh masjidnya: Keuangan 4 Pos, Koreksi Jurnal Pembalik, Master Data, Kategori, Program, Mustahik, Musafir 24J, Natura, Identitas & Akun. |
| **Pak Ahmad (Petugas 24 Jam)** | `marbot` | `marbot@masjidalfalahgadang.com` | `password123` | Operasional harian: Dashboard ringkas, Pencatatan **Musafir 24 Jam** (OCR KTP + Foto Wajah), dan **Donasi Natura**. |
| **Ust. Dr. H. Ahmad Fauzi, M.Ag** | `khatib` | `khatib@masjidalfalahgadang.com` | `password123` | Akun peran Khatib / Imam (disiapkan untuk modul jadwal khutbah & kajian). |

### URL Akses Penting (Lokal Laragon)
* **Halaman Login:** `http://masjid.test/public/login`
* **Dashboard Takmir:** `http://masjid.test/public/takmir`
* **Display Digital TV (Publik 16:9):** `http://masjid.test/public/display/al-falah-gadang`
* **Mockup Sakinah UI v2 (12 Halaman):** `http://masjid.test/mockup/v2/`

---

## 8. Rencana Tindak Lanjut (Roadmap)

- [x] Pemilihan *tech stack* yang efisien, hemat biaya perawatan, **100% kompatibel Laragon & hosting cPanel**.
- [x] Penentuan desain Dashboard Takmir & peningkatan ke **Sakinah UI v2** (*light/dark mode*, lengkung mihrab, halaman login bersih logo & nama masjid).
- [x] Perancangan skema database (ERD) *multi-tenant* → [skema_database_erd.md](skema_database_erd.md).
- [x] Implementasi modul inti di Laravel (Keuangan 4 Pos + Koreksi Jurnal Pembalik, Master Utilitas/Pengurus/Aset + Foto, Kategori Dinamis, Program Dinamis, Mustahik AES-256, Musafir 24 Jam OCR, Donasi Natura Kanban, Identitas Masjid, Akun & Peran, Display TV).
- [ ] Uji coba lapangan tahap pertama di Masjid Al Falah Gadang & persiapan *deployment* ke hosting cPanel.