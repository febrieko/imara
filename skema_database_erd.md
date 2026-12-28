# Skema Database (ERD) Multi-Tenant — Aplikasi Manajemen Masjid Terpadu

**Stack Target:** Laravel (PHP 8.2/8.3+) · MySQL 8 / MariaDB (100% Kompatibel Laragon & Shared Hosting cPanel)  
**Arsitektur:** Single-Database *Multi-Tenant* berbasis kolom `masjid_id` (diisolasi otomatis via *Laravel Global Scope*).  
**Prinsip Utama:** Pemisahan Pos Dana Syariat (*Fund Segregation*), Privasi Data Mustahik & Musafir (*Hifdzul 'Irdh* + Enkripsi AES-256 + *Audit Log*), dan *Offline-First* untuk Display TV.

---

## 1. Diagram Relasi Entitas (ERD)

```mermaid
erDiagram
    masjids ||--o{ users : memiliki
    masjids ||--o{ pos_danas : mengelola
    masjids ||--o{ transaksis : mencatat
    masjids ||--o{ mustahiks : mendata
    masjids ||--o{ penyaluran_bantuans : menyalurkan
    masjids ||--o{ musafir_profiles : mengenali
    masjids ||--o{ musafir_kunjungans : mencatat
    masjids ||--o{ jadwal_dakwahs : menjadwalkan
    masjids ||--o{ marbot_checklists : memantau
    masjids ||--o{ laporan_kerusakans : mencatat
    masjids ||--|| display_configs : mengatur
    masjids ||--o{ display_slides : menayangkan
    masjids ||--o{ audit_logs : mengaudit

    pos_danas ||--o{ transaksis : mengelompokkan
    users ||--o{ transaksis : menginput_atau_donasi
    mustahiks ||--o{ penyaluran_bantuans : menerima
    transaksis ||--o{ penyaluran_bantuans : mendanai
    musafir_profiles ||--o{ musafir_kunjungans : riwayat_singgah
    users ||--o{ musafir_kunjungans : petugas_checkin
    users ||--o{ jadwal_dakwahs : khatib_atau_imam
    users ||--o{ marbot_checklists : pelaksana
    users ||--o{ audit_logs : pelaku_akses

    masjids {
        bigint id PK
        varchar kode_masjid UK
        varchar slug UK
        varchar nama
        text alamat
        decimal latitude
        decimal longitude
        varchar logo_path
        json tema_warna
        boolean fitur_musafir_24j
        timestamp created_at
    }

    users {
        bigint id PK
        bigint masjid_id FK
        varchar nama
        varchar email
        varchar no_hp
        varchar password
        enum role
        boolean is_active
    }

    pos_danas {
        bigint id PK
        bigint masjid_id FK
        enum kategori_syariah
        varchar nama_pos
        decimal saldo_saat_ini
        boolean terkunci_asnaf
        boolean pokok_abadi
    }

    transaksis {
        bigint id PK
        bigint masjid_id FK
        bigint pos_dana_id FK
        bigint user_id FK
        enum tipe
        varchar akad
        decimal nominal_pokok
        decimal biaya_admin
        enum penanggung_admin
        enum metode_bayar
        varchar referensi_gateway
        enum status
        text keterangan
        timestamp tanggal_transaksi
    }

    mustahiks {
        bigint id PK
        bigint masjid_id FK
        text nik_encrypted
        varchar nik_hash
        text nama_encrypted
        text alamat_encrypted
        varchar wilayah_agregat
        enum kategori_asnaf
        enum status_verifikasi
        bigint diverifikasi_oleh FK
    }

    penyaluran_bantuans {
        bigint id PK
        bigint masjid_id FK
        bigint mustahik_id FK
        bigint transaksi_id FK
        varchar kode_kupon_qr UK
        varchar nama_program
        decimal nominal_bantuan
        timestamp jadwal_ambil
        timestamp diambil_pada
        enum status
    }

    musafir_profiles {
        bigint id PK
        bigint masjid_id FK
        text nik_encrypted
        varchar nik_hash
        text nama_encrypted
        text ttl_encrypted
        varchar jenis_kelamin
        varchar kota_asal
        text alamat_encrypted
        text no_hp_encrypted
    }

    musafir_kunjungans {
        bigint id PK
        bigint masjid_id FK
        bigint musafir_profile_id FK
        bigint petugas_id FK
        enum keperluan
        varchar tujuan_perjalanan
        varchar foto_identitas_path
        varchar foto_wajah_path
        text ocr_raw_encrypted
        timestamp check_in_at
        timestamp check_out_at
        enum status
    }

    jadwal_dakwahs {
        bigint id PK
        bigint masjid_id FK
        bigint ustadz_id FK
        enum jenis
        varchar judul_tema
        timestamp waktu_mulai
        text ringkasan_materi
        decimal ujroh_nominal
        boolean wa_h3_terkirim
        boolean wa_h1_terkirim
        boolean is_live
        varchar live_stream_url
    }

    display_configs {
        bigint id PK
        bigint masjid_id FK
        tinyint koreksi_hijriah
        json durasi_iqomah_json
        tinyint durasi_khusyuk_menit
        text running_text
        boolean live_mode_aktif
        varchar active_live_url
    }

    display_slides {
        bigint id PK
        bigint masjid_id FK
        enum tipe_slide
        varchar judul
        varchar media_path
        int urutan
        boolean is_active
        timestamp tayang_mulai
        timestamp tayang_selesai
    }

    marbot_checklists {
        bigint id PK
        bigint masjid_id FK
        bigint marbot_id FK
        date tanggal
        json daftar_tugas_json
        tinyint persen_selesai
    }

    laporan_kerusakans {
        bigint id PK
        bigint masjid_id FK
        bigint pelapor_id FK
        varchar nama_aset
        text deskripsi
        varchar foto_path
        enum status
    }

    audit_logs {
        bigint id PK
        bigint masjid_id FK
        bigint user_id FK
        varchar aksi
        varchar target_tabel
        bigint target_id
        varchar ip_address
        timestamp created_at
    }
```

---

## 2. Detail Tabel & Aturan Bisnis Syariah

### A. Core Multi-Tenant & Pengguna
1. **`masjids`**
   - Menyimpan identitas tiap tenant masjid (`slug` digunakan untuk Kiosk URL seperti `display.aplikasi.com/al-falah-gadang` dan embed widget website).
   - Kolom `latitude` & `longitude` dipakai untuk perhitungan jadwal sholat otomatis (standar Kemenag RI).
2. **`users`**
   - `role`: `superadmin`, `takmir`, `marbot`, `khatib`, `donatur`, `mustahik`.
   - Indeks gabungan `UNIQUE(masjid_id, email)` agar satu email tetap bisa terdaftar di masjid berbeda jika diperlukan.

---

### B. Keuangan Syariah (*Fund Segregation* & Bebas Gharar)
3. **`pos_danas`**
   - `kategori_syariah`: `operasional`, `zakat`, `wakaf`, `sosial`.
   - **Aturan Kunci Syariat di Level Aplikasi & DB:**
     - Setiap masjid otomatis dibuatkan minimal 4 pos dana terpisah saat *onboarding*.
     - Tidak ada fitur *transfer/gabung saldo* dari `zakat` atau `wakaf` ke `operasional`.
     - `terkunci_asnaf = true` pada pos Zakat mewajibkan setiap pengeluaran (`tipe = keluar`) terhubung ke penerima kategori 8 *asnaf*.
     - `pokok_abadi = true` pada pos Wakaf menjaga saldo pokok tidak berkurang untuk biaya operasional; hanya manfaat/hasil yang boleh disalurkan.
4. **`transaksis`**
   - Menyimpan setiap kas masuk (`masuk`) dan keluar (`keluar`) yang **wajib** memiliki `pos_dana_id` dan teks `akad` yang jelas (misal: *"Infaq Operasional Masjid"* atau *"Zakat Maal"*).
   - Transparansi biaya *payment gateway*: `nominal_pokok`, `biaya_admin`, dan `penanggung_admin` (`donatur` atau `dipotong_donasi`).
   - Kolom `saldo_saat_ini` di `pos_danas` diperbarui di dalam **`DB::transaction()`** dengan `lockForUpdate()` agar bebas *race condition*.

---

### C. Privasi Mustahik (*Hifdzul 'Irdh*)
5. **`mustahiks`**
   - Data sensitif (`nik_encrypted`, `nama_encrypted`, `alamat_encrypted`) dienkripsi menggunakan **Laravel Encrypted Casts (`encrypted`)** berbasis AES-256.
   - `nik_hash` (HMAC-SHA256 + *app key*) digunakan untuk pencarian/cek duplikasi tanpa membuka data asli.
   - `wilayah_agregat` (contoh: `RW 03 Gadang`) dan `kategori_asnaf` (`fakir`, `miskin`, `amil`, `mualaf`, `riqab`, `gharimin`, `fisabilillah`, `ibnu_sabil`) dipakai untuk **laporan publik agregat** di website & Display TV.
6. **`penyaluran_bantuans`**
   - Menghubungkan `mustahik_id` dengan `transaksi_id` (pos Zakat/Sosial) serta menghasilkan `kode_kupon_qr` unik agar pengambilan bantuan tertib & bermartabat.

---

### D. Layanan Masjid Ramah Musafir 24 Jam (OCR Lokal & Enkripsi)
7. **`musafir_profiles`**
   - Memisahkan profil musafir dari riwayat kunjungan agar **musafir yang pernah singgah sebelumnya langsung dikenali** saat *scan* KTP berikutnya (via pencocokan `nik_hash`).
   - Biodata sensitif dienkripsi (`nik_encrypted`, `nama_encrypted`, `ttl_encrypted`, `alamat_encrypted`, `no_hp_encrypted`), sementara `kota_asal` & `jenis_kelamin` disimpan biasa untuk laporan statistik agregat cepat.
8. **`musafir_kunjungans`**
   - Mencatat setiap sesi singgah: `keperluan` (`istirahat_singkat`, `menginap`), `tujuan_perjalanan`, `check_in_at`, `check_out_at`, dan `status` (`aktif`, `selesai`).
   - `foto_identitas_path` & `foto_wajah_path` menyimpan *path* berkas **terenkripsi AES-256** di `storage/app/private/musafir/{masjid_id}/` (tidak pernah berada di folder `public/`).
   - `ocr_raw_encrypted` menyimpan hasil mentah JSON dari pembacaan **Client-Side OCR (`Tesseract.js`)** untuk kebutuhan verifikasi/audit jika diperlukan.

---

### E. Operasional, Dakwah, Display TV & Audit Keamanan
9. **`jadwal_dakwahs`**
   - Mencakup khutbah Jumat, imam rawatib/tarawih, dan kajian rutin.
   - Menyimpan status pengingat otomatis (`wa_h3_terkirim`, `wa_h1_terkirim`), `ringkasan_materi`, transparansi `ujroh_nominal`, serta status `is_live` & `live_stream_url`.
10. **`display_configs` & `display_slides`**
    - Menyimpan konfigurasi *Smart Signage* per masjid: `koreksi_hijriah` (`-1`, `0`, `+1`), `durasi_iqomah_json` per waktu sholat, `durasi_khusyuk_menit`, `running_text`, serta *toggle* `live_mode_aktif` yang disinkronkan via **Smart Polling ringan (ETag/version)** ke layar TV dan *widget* website (100% ramah hosting cPanel).
11. **`marbot_checklists` & `laporan_kerusakans`**
    - Mencatat tugas harian marbot dan laporan kerusakan aset beserta foto langsung ke takmir.
12. **`audit_logs`**
    - Mencatat setiap aksi sensitif (misal: `view_foto_ktp_musafir`, `export_laporan_musafir_detail`, `view_identitas_mustahik`, `edit_transaksi`) lengkap dengan `user_id`, `ip_address`, dan *timestamp*.

---

## 3. Indeks & Optimasi Laravel Migration

Agar kueri *multi-tenant* dan laporan tetap cepat meski data sudah mencapai ratusan ribu baris:
- **Composite Index wajib** di setiap tabel utama:
  - `INDEX (masjid_id, created_at)` pada `transaksis`, `musafir_kunjungans`, `audit_logs`
  - `INDEX (masjid_id, pos_dana_id, tanggal_transaksi)` pada `transaksis` (mempercepat generator **Laporan Jumat**)
  - `INDEX (masjid_id, nik_hash)` pada `mustahiks` dan `musafir_profiles`
  - `INDEX (masjid_id, status, check_in_at)` pada `musafir_kunjungans` (mempercepat filter musafir yang sedang singgah)
- **Global Scope Otomatis:** Buat `Trait BelongsToMasjid` di Laravel yang otomatis menambahkan `WHERE masjid_id = ?` di semua *query* dan mengisi `masjid_id` saat `creating`, sehingga risiko kebocoran data antar-masjid mendekati nol.

