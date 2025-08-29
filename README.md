# Helpdesk 3.0 New Generation

Helpdesk 3.0 New Generation Based On Framework Laravel 10

## Getting started

# Instalasi

### 1. Copy paste file `.env.example` lalu ubah namanya menjadi `.env`

### 2. Sesuaikan pengaturan database

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_name
DB_USERNAME=db_user
DB_PASSWORD=db_password

```

### 3. Sesuaikan pengaruan smtp email

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=smtp_username
MAIL_PASSWORD=smtp_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=mail_form_address@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
MAIL_TESTER='helpdesk@medikaplaza.com'    # Opsional, hanya untuk environment development, jika diisi semua email akan diarahkan ke alamat ini
```

### 4. Jalanakan perintah `composer install`

### 5. Jalankan perintah `npm install`

### 6. Jalankan perintah `php artisan key:generate`

### 7. Jalankan perintah `php artisan config:cache`, kemudian jalankan perintah `php artisan migrate --seed`

### 8. Jalankan perintah `php artisan storage:link`

### 9. Menjalankan aplikasi, `php artisan serve`, kemudain arahkan browser ke [http://127.0.0.1:8000](http://127.0.0.1:8000)

```
#Admin
User : admin@admin.com
Pass : password

#User
User : user@user.com
Pass : password
```

### 10. Untuk Keamanan [PRODUCTION ONLY] Jalankan perintah `php artisan env:encrypt`

# Setup Redis [Coming Soon]`

# Pengaturan Job & Queue

Pengaturan ini digunakan untuk mengirimkan email secara asynchronous

-   Lihat link berikut : [Laravel Task Scheduling](https://laravel.com/docs/10.x/queues)
-   Lihat link berikut : [Laravel Job & Queues](https://laravel.com/docs/10.x/queues)
