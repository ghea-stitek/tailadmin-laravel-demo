# APLIKASI SISTEM INVENTORY BARANG SEDERHANA BERBASIS TAILADMIN LARAVEL 

Aplikasi manajemen inventaris barang sederhana berbasis Laravel dengan mengunakan TAILADMIN dan autentikasi Laravel Fortify, tampilan Tailwind CSS + Alpine.js. Terdapat 2 Modul pada aplikasi ini User Accounts dan Data Barang. Anda bisa mengembangkan modul-modul lainnya mengggunakan modul yang sudah ada.

## PASTIKAN HAL DI BAWAH INI MINIMAL TERPENUHI

Proyek ini dikembangkan dan diuji menggunakan Laragon dengan spesifikasi berikut:

* **PHP**: `8.3.16`

* **Web Server**: Apache `2.4.62` 

* **Database**: MySQL `8.4.3`

* **Composer**

* **Node.js & NPM**

## Langkah Instalasi

Proses instalasi dilakukan melalui terminal/cmd.
 

1. **Clone repository** ke dalam folder `www` Laragon:

   ```
   cd C:\laragon\www
   git clone https://github.com/ghea-stitek/tailadmin-laravel-demo
   cd tailadmin-laravel-demo
   
   ```

2. **Install dependency PHP (Composer)**:

   ```
   composer install
   ```

3. **Konfigurasi file `.env`**:
   Salin file `.env.example` menjadi `.env`:

   ```
   cp .env.example .env
   ```

   Buka file `.env` dan sesuaikan pengaturan URL serta database Anda:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_inventori
   DB_USERNAME=root
   DB_PASSWORD=
   
   ```

4. **Generate application key**:

   ```
   php artisan key:generate
   
   ```

5. **Buat database & jalankan migrasi + seeder**: Buat database kosong di MySQL Laragon (via HeidiSQL / phpMyAdmin) dengan nama databse **db_inventori** atau sesuai nilai `DB_DATABASE` di `.env`, lalu jalankan:

   ```
   php artisan migrate --seed
   
   ```

6. **Install dependency frontend & build aset**:

   ```
   npm install
   npm run build
   
   ```

7. **Jalankan aplikasi**:

   **Buka 2 terminal, kemudian jalankan perintah berikut di masing-masing terminal:**

   ```
   php artisan serve
   ```

   ```
   npm run dev
   ```

## Login Awal

Akses aplikasi melalui browser, kemudian tuliskan url **http://localhost:8000**. Silakan masuk menggunakan akun admin default yang dibuat oleh `database/seeders/AdminUserSeeder.php`:

* **Email**: `admin@gmail.com`

* **Password**: `12345678`


## CARA MENGHAPUS FITUR REGISTER

Buka file config/fortify.php. kemudian beri komentar atau hapus Features::registration() dari array features.
 ```
'features' => [
    // Features::registration(), <-- beri komentar atau hapus ini
    Features::resetPasswords(),
    // Features::emailVerification(),
    Features::updateProfileInformation(),
    Features::updatePasswords(),
    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]),
],
```

## Catatan Troubleshooting

* **Error `Malformed @forelse` atau view/route tidak ter-update**:

  ```
  php artisan optimize:clear
  ```

* **Tampilan Tailwind / Alpine tidak muncul**:
  Pastikan `npm run build` sudah dijalankan tanpa error.
