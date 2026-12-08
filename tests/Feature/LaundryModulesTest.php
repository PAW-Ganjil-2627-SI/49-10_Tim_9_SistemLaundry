<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class LaundryModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_all_modules(): void
    {
        foreach (['/dashboard', '/service', '/customer', '/mesin'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }

        $this->get('/login')->assertOk()->assertSee('Daftar sebagai pelanggan');
        $this->get('/register')->assertOk()->assertSee('Daftar akun');
    }

    #[TestWith([User::ROLE_ADMIN])]
    #[TestWith([User::ROLE_PEKERJA])]
    public function test_staff_can_navigate_to_all_three_modules(string $role): void
    {
        $this->actingAs(User::factory()->create(['role' => $role]));

        $dashboard = $this->get('/dashboard')->assertOk()->assertSee('Ringkasan operasional');

        foreach (['service', 'customer', 'mesin'] as $module) {
            $dashboard->assertSee(route($module.'.index'));
            $this->get('/'.$module)->assertOk();
        }
    }

    public function test_customer_can_read_services_but_cannot_open_staff_modules_or_forms(): void
    {
        $customer = Customer::create(['nama_customer' => 'Pelanggan Lain', 'no_hp' => '081234567890', 'alamat' => 'Bandung']);
        $this->actingAs(User::factory()->create(['role' => User::ROLE_CUSTOMER]));

        $this->get('/dashboard')->assertOk()
            ->assertSee(route('service.index'))
            ->assertDontSee(route('customer.index'))
            ->assertDontSee(route('mesin.index'));
        $this->get('/service')->assertOk()->assertDontSee('Tambah layanan');
        $this->get('/customer')->assertForbidden();
        $this->get(route('customer.show', $customer))->assertForbidden();
        $this->get('/mesin')->assertForbidden();
        $this->get('/service/create')->assertForbidden();
        $this->post('/service', ['kode_servis' => 'LYN-01', 'nama_servis' => 'Cuci', 'harga' => 8000])
            ->assertForbidden();
        $this->assertDatabaseEmpty('service');
    }

    public function test_worker_can_save_customer_data_but_cannot_delete_records_or_change_catalogs(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_PEKERJA]));

        $data = ['nama_customer' => 'Alya Putri', 'no_hp' => '081234567890', 'alamat' => 'Bandung'];
        $this->post('/customer', $data)->assertRedirect(route('customer.index'));
        $customer = Customer::sole();
        $this->put(route('customer.update', $customer), [
            ...$data,
            'alamat' => 'Cimahi',
            'catatan_penanganan' => 'Hindari pengering untuk pakaian wol.',
        ])
            ->assertRedirect(route('customer.index'));
        $this->delete(route('customer.destroy', $customer))->assertForbidden();
        $this->post('/mesin', ['kode_mesin' => 'MSN-001', 'merek' => 'LG', 'model' => 'Giant-C'])
            ->assertForbidden();
        $this->post('/service', ['kode_servis' => 'LYN-01', 'nama_servis' => 'Cuci', 'harga' => 8000])
            ->assertForbidden();
        $this->assertDatabaseHas('customer', [
            'id' => $customer->id,
            'alamat' => 'Cimahi',
            'catatan_penanganan' => 'Hindari pengering untuk pakaian wol.',
        ]);
        $this->get(route('customer.show', $customer))
            ->assertOk()->assertSeeText('Hindari pengering untuk pakaian wol.');

        $this->put(route('customer.update', $customer), [...$data, 'catatan_penanganan' => ''])
            ->assertRedirect(route('customer.index'));
        $this->assertDatabaseHas('customer', ['id' => $customer->id, 'catatan_penanganan' => null]);
    }

    #[TestWith([
        'service', 'service',
        ['kode_servis' => 'LYN-001', 'nama_servis' => 'Cuci kering', 'harga' => 8000, 'jenis_paket' => 'kiloan', 'estimasi_menit' => 1440],
        'nama_servis',
        ['jenis_paket' => 'express', 'estimasi_menit' => 90],
        ['Express', '1 jam 30 menit'],
    ])]
    #[TestWith([
        'customer', 'customer',
        ['nama_customer' => 'Alya Putri', 'no_hp' => '081234567890', 'alamat' => 'Bandung', 'catatan_penanganan' => 'Cuci terpisah.'],
        'nama_customer',
        ['catatan_penanganan' => 'Jangan gunakan pemutih.'],
        ['Jangan gunakan pemutih.'],
    ])]
    #[TestWith([
        'mesin', 'mesins',
        ['kode_mesin' => 'MSN-001', 'merek' => 'LG', 'model' => 'Giant-C', 'jenis_mesin' => 'cuci', 'kapasitas_kg' => '7.50', 'status_operasional' => 'operasional'],
        'merek',
        ['jenis_mesin' => 'pengering', 'kapasitas_kg' => '12.25', 'status_operasional' => 'perawatan'],
        ['Pengering', '12,25 kg', 'Dalam perawatan'],
    ])]
    public function test_admin_can_create_read_update_and_delete_each_module(
        string $module,
        string $table,
        array $data,
        string $displayField,
        array $updates,
        array $updatedLabels,
    ): void {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));

        $this->get(route($module.'.create'))->assertOk();
        $this->post(route($module.'.store'), $data)->assertRedirect(route($module.'.index'));
        $this->assertDatabaseHas($table, ['id' => 1, ...$data]);
        $this->get(route($module.'.show', 1))->assertOk()->assertSee($data[$displayField]);
        $this->get(route($module.'.edit', 1))->assertOk()->assertSee($data[$displayField]);

        $data = [...$data, ...$updates, $displayField => $data[$displayField].' Baru'];
        $this->put(route($module.'.update', 1), $data)->assertRedirect(route($module.'.index'));
        $this->assertDatabaseHas($table, ['id' => 1, ...$data]);
        $this->get(route($module.'.index', ['q' => $data[$displayField]]))->assertOk()->assertSee($data[$displayField]);
        $this->get(route($module.'.show', 1))->assertOk()->assertSeeText($updatedLabels);

        $this->delete(route($module.'.destroy', 1))->assertRedirect(route($module.'.index'));
        $this->assertDatabaseEmpty($table);
    }

    public function test_catalog_rejects_unknown_package_type_and_nonpositive_estimate(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));

        $this->from('/service/create')->post('/service', [
            'kode_servis' => 'LYN-01',
            'nama_servis' => 'Cuci',
            'harga' => 8000,
            'jenis_paket' => 'lainnya',
            'estimasi_menit' => 0,
        ])->assertRedirect('/service/create')->assertSessionHasErrors(['jenis_paket', 'estimasi_menit']);

        $this->assertDatabaseEmpty('service');
    }

    public function test_machine_rejects_invalid_type_capacity_and_operating_status(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));

        $this->from('/mesin/create')->post('/mesin', [
            'kode_mesin' => 'MSN-001',
            'merek' => 'LG',
            'model' => 'Giant-C',
            'jenis_mesin' => 'lainnya',
            'kapasitas_kg' => '-1',
            'status_operasional' => 'lainnya',
        ])->assertRedirect('/mesin/create')->assertSessionHasErrors(['jenis_mesin', 'kapasitas_kg', 'status_operasional']);

        $this->assertDatabaseEmpty('mesins');
    }
}
