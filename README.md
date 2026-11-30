## Prasyarat Sistem
Pastikan perangkat Anda sudah terpasang perangkat lunak berikut:
* **PHP** >= 8.3
* **Composer**
* **Git**

---

## Langkah Instalasi

1. **Clone Repository**
   ```bash
   git clone [https://github.com/abiisaleh/laravel-cmsdkpp.git](https://github.com/abiisaleh/laravel-cmsdkpp.git)
   cd nama-repository
   ```

2. **Install Dependensi PHP (Composer)**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   *(Pengguna Windows Command Prompt bisa menggunakan `copy .env.example .env`)*

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Buat Symbolic Link Storage (Opsional)**
   Jika aplikasi memiliki fitur upload gambar atau file:
   ```bash
   php artisan storage:link
   ```

---

## Menjalankan Aplikasi

Jalankan server pengembangan lokal Laravel:
```bash
php artisan serve
```
Akses aplikasi melalui browser di alamat: `http://127.0.0.1:8000`