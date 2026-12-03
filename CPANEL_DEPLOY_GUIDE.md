# Panduan Deploy Laravel ke Shared Hosting (cPanel)

Panduan praktis untuk mengunggah dan menjalankan aplikasi **Event.YogyaGrandKarawang** di akun Shared Hosting cPanel.

---

### Langkah 1: Buat Database MySQL di cPanel
1. Masuk ke cPanel hosting Anda.
2. Buka menu **MySQL Database Wizard**.
3. Buat nama database (misal: `u1234567_event`).
4. Buat user database & password yang kuat (misal user: `u1234567_dbuser`).
5. Centang **ALL PRIVILEGES** untuk memberikan izin penuh, lalu klik *Make Changes*.

---

### Langkah 2: Import File SQL ke phpMyAdmin
1. Kembali ke beranda cPanel, buka **phpMyAdmin**.
2. Klik nama database yang baru dibuat di panel kiri.
3. Klik tab **Import** di bagian atas.
4. Klik tombol **Choose File** dan pilih file:
   `database/event_yogyakarawang.sql` dari project ini.
5. Klik **Go** / **Kirim** di bagian bawah. Seluruh tabel dan data awal akan langsung terisi.

---

### Langkah 3: Siapkan File Project untuk Upload
Ada 2 metode penempatan file di cPanel:

#### Struktur Rekomendasi (Aman & Standar):
1. Zip seluruh folder project `event.yogyakarawang` (kecuali folder `vendor` jika ingin composer install di hosting, ATAU sertakan `vendor` jika hosting tidak punya akses SSH terminal).
2. Di cPanel **File Manager**:
   - Buat folder di luar `public_html`, misalnya: `/home/username/event_app/`
   - Ekstrak seluruh file project ke dalam `/home/username/event_app/`
   - Pindahkan seluruh isi dari `/home/username/event_app/public/` ke dalam `public_html` (atau subdomain folder `event.domainanda.com`).
3. Edit file `public_html/index.php`:
   Ubah baris path autoload dan bootstrap agar mengarah ke folder `event_app`:
   ```php
   require __DIR__.'/../event_app/vendor/autoload.php';
   $app = require_once __DIR__.'/../event_app/bootstrap/app.php';
   ```

---

### Langkah 4: Sesuaikan File `.env`
Buka file `.env` di folder project cPanel dan sesuaikan:

```env
APP_NAME="Event.YogyaGrandKarawang"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://event.domainanda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u1234567_event
DB_USERNAME=u1234567_dbuser
DB_PASSWORD=PasswordDatabaseAnda

FILESYSTEM_DISK=public
```

---

### Langkah 5: Hubungkan Storage Symlink (Foto Banner & Bukti Transfer)
Di cPanel:
1. Jika hosting Anda memiliki **Terminal / SSH**:
   Jalankan:
   ```bash
   php artisan storage:link
   ```
2. Jika hosting **tanpa Terminal / SSH**:
   Anda dapat membuat file bantuan sementara `link.php` di dalam `public_html`:
   ```php
   <?php
   symlink('/home/username/event_app/storage/app/public', '/home/username/public_html/storage');
   echo "Symlink Berhasil Dibuat!";
   ```
   Buka `https://event.domainanda.com/link.php` sekali di browser, setelah muncul pesan berhasil, hapus file `link.php`.

---

### Langkah 6: Login Admin
- URL Panel Admin: `https://event.domainanda.com/admin`
- **PIN Default**: `112233`

