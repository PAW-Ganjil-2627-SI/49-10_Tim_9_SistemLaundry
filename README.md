# Sistem Laundry

Jalankan aplikasi Laravel dari root repositori. Dashboard menghubungkan modul Service (Layanan), Customer (Pelanggan), dan Mesin melalui satu akun dan satu database.

- **Layanan & Tarif** mengelola paket Kiloan, Satuan, dan Express, beserta tarif dan estimasi waktu pengerjaan.
- **Mesin & Peralatan** mencatat jenis mesin cuci atau pengering, merek, model, kapasitas dalam kg, dan status operasional.
- **Data Pelanggan** mencatat nama, nomor HP, alamat, dan catatan opsional untuk penanganan pakaian.

| Peran | Layanan | Pelanggan | Mesin |
| --- | --- | --- | --- |
| Admin | Lihat, tambah, ubah, hapus | Lihat, tambah, ubah, hapus | Lihat, tambah, ubah, hapus |
| Pekerja | Lihat | Lihat, tambah, ubah | Lihat |
| Customer | Lihat | Data kontak sendiri di dashboard | — |

## Menjalankan aplikasi

Gunakan PHP 8.3 atau lebih baru, Composer, dan ekstensi PDO SQLite.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000. Pada lingkungan `local`, seeder menambahkan data contoh dan tiga akun demo dengan kata sandi `password123`.

| Peran | Email |
| --- | --- |
| Admin | `admin@laundry.test` |
| Pekerja | `pekerja@laundry.test` |
| Customer | `customer@laundry.test` |

Form **Daftar** membuat akun customer dan menyimpan data kontaknya di modul Pelanggan. Buat akun staf dengan `php artisan laundry:buat-akun-staf pekerja@example.com` atau tambahkan `--role=admin` untuk administrator. Perintah meminta kata sandi tanpa menampilkannya.

Untuk database root yang sudah dipakai, pertahankan pengaturan koneksinya dan jalankan `php artisan migrate` setelah mencadangkan data. Data lama tetap bisa dibuka. Lengkapi jenis paket, estimasi, jenis mesin, kapasitas, dan status lewat formulir edit saat informasinya tersedia. Data yang tersimpan di database proyek mandiri `customer/` atau `mesin/` perlu diimpor terpisah.

Endpoint `/api/mesins` menggunakan sesi login yang sama. Admin dan pekerja bisa membaca. Admin bisa menulis dengan token CSRF dari sesi. Klien API dapat mengirim `jenis_mesin`, `kapasitas_kg`, dan `status_operasional`. Ketiga kolom tambahan ini opsional untuk klien API.

## Pengembangan

- Jalankan `php artisan test` untuk menguji autentikasi, CRUD, dan pembatasan akses.
- Siapkan panduan, skill, dan konfigurasi Laravel Boost dengan `php artisan boost:install` di lingkungan lokal.

Foto [Laundromat di Arlington, Massachusetts](https://commons.wikimedia.org/wiki/File:Laundromat_-_Arlington,_MA.jpg).
