# Panduan Deploy IMARA di aaPanel (`https://imara.mitrapedia.my.id`)

**Repository:** `https://github.com/febrieko/imara.git`  
**Site Directory:** `/www/wwwroot/imara.mitrapedia.my.id`  
**Domain:** `https://imara.mitrapedia.my.id`

---

## 1. Persiapan di aaPanel

1. **App Store aaPanel:** Pastikan sudah terpasang:
   - **Nginx** (atau Apache)
   - **PHP 8.2 / 8.3** (ekstensi wajib: `fileinfo`, `openssl`, `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `gd`)
   - **MySQL / MariaDB**
2. **Buat Website & Database di aaPanel:**
   - Masuk ke menu **Website → Add site**:
     - Domain: `imara.mitrapedia.my.id`
     - Root directory: `/www/wwwroot/imara.mitrapedia.my.id`
     - Database: pilih **MySQL** (catat nama database, username, dan password-nya)
     - PHP Version: **PHP-8.3** (atau **PHP-8.2**)
3. **Pastikan `proc_open` & `symlink` tidak diblokir PHP (untuk Composer):**
   - Buka **App Store → PHP 8.3 → Setting → Disabled functions** → hapus `proc_open` dan `proc_close` jika ada.

---

## 2. Clone Repository & Setup Awal (Terminal / SSH)

Buka **Terminal** di aaPanel (atau SSH ke server), lalu jalankan perintah berikut:

```bash
cd /www/wwwroot/imara.mitrapedia.my.id

# Jika folder masih berisi file default aaPanel (index.html, 404.html, .user.ini), bersihkan dulu:
chattr -i .user.ini 2>/dev/null || true
rm -rf ./* ./.htaccess

# Clone dari GitHub
git clone https://github.com/febrieko/imara.git .

# Install dependensi PHP Laravel (tanpa dev)
composer install --no-dev --optimize-autoloader --no-interaction

# Siapkan file .env
cp .env.example .env
php artisan key:generate
```

Edit file `.env` (bisa lewat **Files** di aaPanel atau `nano .env`):

```env
APP_NAME="IMARA"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://imara.mitrapedia.my.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=NAMA_DB_AAPANEL
DB_USERNAME=USER_DB_AAPANEL
DB_PASSWORD=PASSWORD_DB_AAPANEL
```

Kemudian jalankan migrasi, seeder awal, dan atur izin folder:

```bash
php artisan migrate --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

mkdir -p public/uploads storage/app/private/musafir
chown -R www:www /www/wwwroot/imara.mitrapedia.my.id
chmod -R 775 storage bootstrap/cache public/uploads
```

---

## 3. Pengaturan Wajib Website di aaPanel

Buka menu **Website → imara.mitrapedia.my.id → Settings**:

1. **Site directory → Running directory:**
   - Ubah dari `/` menjadi **`/public`** lalu klik **Save**.
   - *(Jika `open_basedir` aktif dan menyebabkan error, matikan sementara **Anti-XSS attack (Base directory limit)** atau pastikan `.user.ini` ada di `/www/wwwroot/imara.mitrapedia.my.id`.)*
2. **URL Rewrite (untuk Nginx):**
   - Pilih preset **`laravel5`** (atau isi manual):
     ```nginx
     location / {
         try_files $uri $uri/ /index.php?$query_string;
     }
     ```
3. **SSL (HTTPS):**
   - Buka tab **SSL → Let's Encrypt** → centang `imara.mitrapedia.my.id` → klik **Apply**, lalu aktifkan **Force HTTPS**.

---

## 4. Cron Job (Untuk Tugas Terjadwal & Backup)

Buka menu **Cron → Add Task**:
- **Type of Task:** Shell Script
- **Name:** `IMARA Laravel Scheduler`
- **Period:** Every `1` Minute
- **Script content:**
  ```bash
  cd /www/wwwroot/imara.mitrapedia.my.id && php artisan schedule:run >> /dev/null 2>&1
  ```

---

## 5. Keamanan Setelah Online

1. Buka `https://imara.mitrapedia.my.id/login`
2. Login dengan akun awal:
   - Email: `takmir@masjidalfalahgadang.com`
   - Sandi: `password123`
3. **Wajib segera ganti kata sandi** semua akun bawaan melalui menu **🔐 Akun & Peran** (`/takmir/akun`).
4. Untuk update aplikasi di kemudian hari setelah Anda `git push` dari laptop, cukup jalankan di server:
   ```bash
   bash /www/wwwroot/imara.mitrapedia.my.id/deploy_aapanel.sh
   ```

