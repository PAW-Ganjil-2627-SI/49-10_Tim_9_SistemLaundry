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

| Peran | Email |
| --- | --- |
| Admin | `admin@laundry.test` |
| Pekerja | `pekerja@laundry.test` |
| Customer | `customer@laundry.test` |
