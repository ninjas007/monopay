# Panduan Deploy FinanceFlow di VPS

Dokumen ini menjelaskan deployment Laravel 11 pada VPS Ubuntu 22.04/24.04 menggunakan Nginx, PHP-FPM, SQLite, dan HTTPS.

## 1. Persyaratan VPS

- Ubuntu 22.04 atau 24.04
- Domain/subdomain yang sudah mengarah ke IP VPS
- Akses SSH dengan pengguna `sudo`
- Port `22`, `80`, dan `443` terbuka
- PHP 8.2 atau lebih baru
- Nginx
- Composer 2
- Node.js 20 LTS dan npm

Contoh:

- Domain: `jualanfile.com`
- Direktori aplikasi: `/var/www/keuangan`
- Pengguna aplikasi: `www-data`
- Pengguna SSH: `ubuntu`

## 2. Siapkan VPS

Masuk ke VPS, lalu install paket dasar:

```bash
sudo apt update
sudo apt upgrade -y
sudo apt install -y curl git unzip nginx sqlite3 certbot python3-certbot-nginx

sudo apt install -y software-properties-common
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update
sudo apt install -y php8.3 php8.3-cli php8.3-fpm php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-sqlite3 php8.3-intl php8.3-bcmath \
  php8.3-zip
```

Pastikan PHP-FPM aktif:

```bash
sudo systemctl enable --now php8.3-fpm
php -v
```

Install Composer:

```bash
curl -sS https://getcomposer.org/installer -o /tmp/composer-setup.php
sudo php /tmp/composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer --version
```

Install Node.js 20 LTS dan npm:

```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
node -v
npm -v
```

## 3. Ambil Source Code

Buat direktori dan clone repository:

```bash
sudo mkdir -p /var/www/keuangan
sudo chown ubuntu:www-data /var/www/keuangan

git clone <URL_REPOSITORY> /var/www/keuangan
cd /var/www/keuangan
```

Jika sudah ada directory kosong atau direktori aplikasi telah disiapkan, sesuaikan perintah clone.

## 4. Install Dependency

```bash
cd /var/www/keuangan

composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

Gunakan `npm ci` saat `package-lock.json` tersedia dan sinkron dengan `package.json`.

## 5. Konfigurasi Environment

Salin contoh environment:

```bash
cp .env.example .env
nano .env
```

Konfigurasi minimum untuk produksi:

```dotenv
APP_NAME="FinanceFlow"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=Asia/Jakarta
APP_URL=https://jualanfile.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database

FILESYSTEM_DISK=local

MAIL_MAILER=log
MAIL_FROM_ADDRESS="noreply@jualanfile.com"
MAIL_FROM_NAME="FinanceFlow"

GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/settings/google/callback"
GOOGLE_SHEETS_RANGE="Sheet1!A:F"

VITE_APP_NAME="${APP_NAME}"
```

Buat `APP_KEY`:

```bash
php artisan key:generate
```

`APP_URL` harus memakai domain produksi dan protocol `https`.

## 6. Siapkan Database SQLite

Aplikasi ini menggunakan SQLite sebagai database bawaan:

```bash
cd /var/www/keuangan

touch database/database.sqlite
php artisan migrate --force
```

Opsional, buat akun demo:

```bash
php artisan db:seed --force
```

Data demo default:

- Email: `demo@financeflow.test`
- Password: `password`

**Wajib ubah atau hapus akun demo sebelum aplikasi dipakai secara publik.**

Untuk mysql atau PostgreSQL, ubah `DB_CONNECTION` beserta variabel `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`, lalu jalankan migration.

## 7. Siapkan Cache dan Izin File

```bash
cd /var/www/keuangan

php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

sudo chown -R ubuntu:www-data storage bootstrap/cache database
sudo chmod -R ug+rwX storage bootstrap/cache database
sudo chmod 664 database/database.sqlite
```

Pastikan direktori `storage/framework` dapat ditulis oleh `www-data` dan proses deployment tetap memiliki hak tulis:

```bash
sudo find storage bootstrap/cache -type d -exec chmod ug+rwx {} +
sudo find storage bootstrap/cache -type f -exec chmod ug+rw {} +
```

## 8. Konfigurasi Google OAuth dan Spreadsheet

Jika fitur Google Sheets dipakai:

1. Buka Google Cloud Console.
2. Buat OAuth 2.0 Client ID bertipe Web Application.
3. Tambahkan authorized redirect URI:

```text
https://jualanfile.com/settings/google/callback
```

4. Masukkan `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` ke `.env`.
5. Jalankan:

```bash
php artisan config:clear
php artisan config:cache
```

Nilai Google redirect tetap perlu disesuaikan saat deploy ke domain lain.

## 9. Konfigurasi Nginx

Buat virtual host HTTP:

```bash
sudo nano /etc/nginx/sites-available/keuangan
```

Isi:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name jualanfile.com www.jualanfile.com;
    root /var/www/keuangan/public;

    index index.php;
    charset utf-8;
    client_max_body_size 20M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /manifest.webmanifest {
        add_header Cache-Control "no-cache";
        default_type application/manifest+json;
    }

    location = /sw.js {
        add_header Cache-Control "no-cache";
        add_header Service-Worker-Allowed "/";
        default_type application/javascript;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param HTTP_PROXY "";
        fastcgi_read_timeout 300;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan site:

```bash
sudo ln -s /etc/nginx/sites-available/keuangan /etc/nginx/sites-enabled/keuangan
sudo nginx -t
sudo systemctl reload nginx
```

Jika ada default site yang menggunakan port `80`, nonaktifkan atau pastikan hanya satu virtual host yang menangani domain:

```bash
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

## 10. Aktifkan HTTPS

```bash
sudo certbot --nginx -d jualanfile.com -d www.jualanfile.com
sudo systemctl enable --now certbot.timer
sudo certbot renew --dry-run
```

Jalankan HTTPS wajib karena PWA, service worker, dan permission browser modern memerlukan secure context.

Setelah HTTPS aktif, edit `.env` sehingga `APP_URL=https://jualanfile.com`, lalu:

```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 11. Queue dan Service Worker

Aplikasi saat ini memakai `QUEUE_CONNECTION=database`. Jika tidak ada fitur yang dispatch job, queue tidak wajib dijalankan. Jika ada job baru atau queue dipakai, buat worker dengan `systemd`:

```bash
sudo nano /etc/systemd/system/keuangan-queue.service
```

Isi:

```ini
[Unit]
Description=FinanceFlow Laravel Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/keuangan
ExecStart=/usr/bin/php /var/www/keuangan/artisan queue:work --sleep=3 --tries=3 --timeout=90
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

Aktifkan:

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now keuangan-queue
sudo systemctl status keuangan-queue
```

Untuk queue database, migration `jobs`, `job_batches`, dan `failed_jobs` harus sudah dijalankan.

Service worker aplikasi berada di `public/sw.js` dan harus dilayani HTTPS dari root domain.

## 12. Scheduler

Saat ini [routes/console.php](routes/console.php) hanya berisi contoh command bawaan dan tidak ada scheduler aplikasi yang penting. Jika ditambahkan scheduled task, tambahkan cron Laravel:

```bash
sudo crontab -u www-data -e
```

Tambahkan:

```cron
* * * * * cd /var/www/keuangan && php artisan schedule:run >> /dev/null 2>&1
```

## 13. Firewall

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
sudo ufw status
```

## 14. Verifikasi Deployment

Periksa service dan akses:

```bash
sudo systemctl status nginx php8.3-fpm
curl -I https://jualanfile.com
curl -I https://jualanfile.com/manifest.webmanifest
curl -I https://jualanfile.com/sw.js
php artisan about
```

Buka di browser:

- `https://jualanfile.com`
- `/login`
- `/dashboard`
- `/settings`
- `/manifest.webmanifest`
- `/sw.js`

Verifikasi juga:

- Login dan logout
- Tambah dan hapus transaksi
- Export laporan
- Koneksi Google Sheets
- APK NotificationFlow dapat diunduh dari halaman settings
- API Android dapat login dan mengirim transaksi
- PWA dapat dibuka dan service worker terdaftar

## 15. Deploy Pembaruan

Gunakan versi release berikut setiap kali melakukan update:

```bash
cd /var/www/keuangan

git fetch --all
git pull --ff-only

composer install --no-dev --optimize-autoloader
npm ci
npm run build

php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

sudo systemctl reload php8.3-fpm
sudo systemctl reload nginx
```

Jika queue worker aktif:

```bash
php artisan queue:restart
```

Untuk deployment tanpa downtime, gunakan `php artisan down` hanya jika migrasi berisiko atau perubahan tidak kompatibel dengan versi lama:

```bash
php artisan down
# jalankan update
php artisan up
```

## 16. Backup dan Pemulihan SQLite

Backup database dan file storage:

```bash
sudo mkdir -p /var/backups/financeflow

sudo sqlite3 /var/www/keuangan/database/database.sqlite \
  ".backup '/var/backups/financeflow/database-$(date +%F-%H%M%S).sqlite'"

sudo tar -czf "/var/backups/financeflow/storage-$(date +%F-%H%M%S).tar.gz" \
  -C /var/www/keuangan storage
```

Tambahkan cron harian sebagai contoh:

```cron
0 2 * * * sqlite3 /var/www/keuangan/database/database.sqlite ".backup '/var/backups/financeflow/database-$(date +\\%F).sqlite'"
0 3 * * * tar -czf "/var/backups/financeflow/storage-$(date +\\%F).tar.gz" -C /var/www/keuangan storage
```

Pemulihan database:

```bash
php artisan down
cp /var/backups/financeflow/database-TANGGAL.sqlite database/database.sqlite
sudo chown ubuntu:www-data database/database.sqlite
chmod 664 database/database.sqlite
php artisan up
```

## 17. Log dan Troubleshooting

Log Laravel:

```bash
tail -n 100 /var/www/keuangan/storage/logs/laravel.log
```

Log Nginx:

```bash
sudo tail -n 100 /var/log/nginx/error.log
sudo tail -n 100 /var/log/nginx/access.log
```

Log PHP-FPM:

```bash
sudo journalctl -u php8.3-fpm --since "1 hour ago"
```

Masalah izin file:

```bash
cd /var/www/keuangan
sudo chown -R ubuntu:www-data storage bootstrap/cache database
sudo chmod -R ug+rwX storage bootstrap/cache database
```

Masalah perubahan `.env` tidak terbaca:

```bash
php artisan optimize:clear
php artisan config:cache
```

Masalah `500` pada SQLite:

```bash
touch database/database.sqlite
sudo chown ubuntu:www-data database/database.sqlite
chmod 664 database/database.sqlite
php artisan migrate --force
```

Masalah Vite asset tidak muncul:

```bash
npm ci
npm run build
php artisan optimize:clear
```

Masalah permission / CSRF saat HTTPS:

- Pastikan `APP_URL` menggunakan `https://`
- Pastikan reverse proxy atau Nginx mengirim header yang benar
- Bersihkan cache config dan cookie browser
- Pastikan domain pada Google OAuth sama persis dengan domain produksi

## 18. Checklist Sebelum Go-Live

- [ ] DNS domain sudah mengarah ke VPS
- [ ] HTTPS aktif dan valid
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_KEY` sudah dibuat
- [ ] `APP_URL` memakai domain HTTPS
- [ ] Database backup sudah tersedia
- [ ] Migration sudah dijalankan
- [ ] Permission `storage`, `bootstrap/cache`, dan `database` benar
- [ ] Izin folder tidak terlalu terbuka
- [ ] Akun demo sudah diubah/dihapus
- [ ] Google OAuth redirect URI sudah benar
- [ ] Vite assets sudah dibuild
- [ ] Service worker dapat diakses
- [ ] APK NotificationFlow dapat diunduh
- [ ] Queue worker aktif jika queue dipakai
- [ ] Cron aktif jika scheduler dipakai
- [ ] Firewall aktif
