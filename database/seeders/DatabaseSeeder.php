<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Mesin;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isLocal()) {
            return;
        }

        User::firstOrCreate(['email' => 'admin@laundry.test'], [
            'name' => 'Admin Laundry',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
        ]);
        User::firstOrCreate(['email' => 'pekerja@laundry.test'], [
            'name' => 'Pekerja Laundry',
            'password' => 'password123',
            'role' => User::ROLE_PEKERJA,
        ]);
        $customerAccount = User::firstOrCreate(['email' => 'customer@laundry.test'], [
            'name' => 'Dita Lestari',
            'password' => 'password123',
            'role' => User::ROLE_CUSTOMER,
        ]);

        if ($customerAccount->wasRecentlyCreated) {
            $customerAccount->customer()->create([
                'nama_customer' => 'Dita Lestari',
                'no_hp' => '081200000001',
                'alamat' => 'Bandung, Jawa Barat',
                'catatan_penanganan' => 'Cuci pakaian putih secara terpisah.',
            ]);
        }

        if (! Service::exists()) {
            Service::create([
                'kode_servis' => 'LYN-001', 'nama_servis' => 'Cuci Kering', 'harga' => 8000,
                'jenis_paket' => 'kiloan', 'estimasi_menit' => 1440,
            ]);
            Service::create([
                'kode_servis' => 'LYN-002', 'nama_servis' => 'Cuci Satuan', 'harga' => 6000,
                'jenis_paket' => 'satuan', 'estimasi_menit' => 2880,
            ]);
            Service::create([
                'kode_servis' => 'LYN-003', 'nama_servis' => 'Cuci dan Setrika', 'harga' => 12000,
                'jenis_paket' => 'kiloan', 'estimasi_menit' => 2880,
            ]);
            Service::create([
                'kode_servis' => 'LYN-004', 'nama_servis' => 'Cuci Express', 'harga' => 18000,
                'jenis_paket' => 'express', 'estimasi_menit' => 360,
            ]);
        }

        if (! Mesin::exists()) {
            Mesin::create([
                'kode_mesin' => 'MSN-001', 'merek' => 'LG', 'model' => 'Giant-C 13 kg',
                'jenis_mesin' => 'cuci', 'kapasitas_kg' => 13, 'status_operasional' => 'operasional',
            ]);
            Mesin::create([
                'kode_mesin' => 'MSN-002', 'merek' => 'Electrolux', 'model' => 'myPRO WE170P',
                'jenis_mesin' => 'cuci', 'kapasitas_kg' => 8, 'status_operasional' => 'perawatan',
            ]);
            Mesin::create([
                'kode_mesin' => 'MSN-003', 'merek' => 'Speed Queen', 'model' => 'SWNMN2SP115TW01',
                'jenis_mesin' => 'cuci', 'kapasitas_kg' => 10.5, 'status_operasional' => 'operasional',
            ]);
            Mesin::create([
                'kode_mesin' => 'MSN-004', 'merek' => 'Maytag', 'model' => 'Commercial Dryer MDG20PN',
                'jenis_mesin' => 'pengering', 'kapasitas_kg' => 10, 'status_operasional' => 'tidak_operasional',
            ]);
        }

        if (Customer::count() === 1 && $customerAccount->wasRecentlyCreated) {
            Customer::create(['nama_customer' => 'Raka Pratama', 'no_hp' => '081200000002', 'alamat' => 'Bandung, Jawa Barat']);
            Customer::create(['nama_customer' => 'Nadia Putri', 'no_hp' => '081200000003', 'alamat' => 'Cimahi, Jawa Barat']);
        }
    }
}
