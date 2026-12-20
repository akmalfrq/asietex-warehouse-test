# SISTEM INVENTORY ATK PAK HENDRA

## 1. Cara Menjalankan

- Tech stack dan versi:

    > PHP ^8.2,
    > Laravel ^12.0,
    > Laravel Sanctum ^4.0 (autentikasi API)

- Prasyarat yang harus terinstall:

    > PHP >= 8.2
    > MySQL
    > Composer >= 2.8.8 atau terbaru

- Cara mengisi konfigurasi (.env):

    > pastikan composer sudah terinstall
    > jalankan di cmd di root project: **composer install**
    > copy file [.env.example] dengan nama baru [.env], lalu ubah bagian database:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE={nama_database}
    DB_USERNAME=root
    DB_PASSWORD=

- Cara menyiapkan database:

    > install mysql/mariadb langsung atau menggunakan laragon
    > Buat database dengan nama {nama_database} yang sudah di atur pada file .env

- Cara menjalankan aplikasi:

    > jalankan di cmd di root project:
    - php artisan key:generate
    - php artisan install:api
    - php artisan migrate
    - php artisan db:seed
    - php artisan serve --no-reload (menjalankan virtual server)

    > Misal laravel berjalan di http://localhost:8000
    > Akses URL http://localhost:8000/app (pastikan database sudah berjalan)

## 2. Akun Uji Coba

| Role | Email             | Password | Yang bisa dilakukan |
| ---- | ----------------- | -------- | ------------------- |
| ---- | petugas1@mail.com | password | ALL                 |
| ---- | petugas2@mail.com | password | ALL                 |

## 3. Keputusan dan Asumsi

Kenapa memilih kasus ini: Karena dari 3 kasus, kasus ini akan terpakai oleh 2 yang lain juga. Di ketiga kasus terdapat bahan/stock dimana bahan/stock perlu dicatat.

| Hal yang kurang jelas | Keputusan saya | Alasannya |
| --------------------- | -------------- | --------- |

## 4. Yang Belum Selesai

Bagian yang belum selesai atau masih bermasalah (kalau ada): tidak ada
