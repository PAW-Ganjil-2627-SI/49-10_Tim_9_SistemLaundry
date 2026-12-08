<?php

namespace Tests\Feature;

use App\Models\Mesin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MesinApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_machine_api_requires_a_staff_session(): void
    {
        $this->getJson('/api/mesins')->assertUnauthorized();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_CUSTOMER]))
            ->getJson('/api/mesins')->assertForbidden();
    }

    public function test_workers_can_search_machine_inventory_without_modifying_it(): void
    {
        Mesin::create(['kode_mesin' => 'MSN-001', 'merek' => 'LG', 'model' => 'Giant-C']);
        Mesin::create(['kode_mesin' => 'MSN-002', 'merek' => 'Electrolux', 'model' => 'myPRO']);

        $this->actingAs(User::factory()->create(['role' => User::ROLE_PEKERJA]));
        $this->getJson('/api/mesins?search=Giant')
            ->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.kode_mesin', 'MSN-001');
        $this->patchJson('/api/mesins/1', ['merek' => 'Ubah'])->assertForbidden();
        $this->assertDatabaseHas('mesins', ['id' => 1, 'merek' => 'LG']);
    }

    public function test_admin_can_create_and_patch_a_machine_through_the_api(): void
    {
        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]));

        $response = $this->postJson('/api/mesins', ['kode_mesin' => 'MSN-003', 'merek' => 'LG', 'model' => 'Giant-C'])
            ->assertCreated()->assertJsonPath('data.kode_mesin', 'MSN-003');
        $id = $response->json('data.id');

        $this->patchJson('/api/mesins/'.$id, ['merek' => 'Samsung'])
            ->assertOk()->assertJsonPath('data.merek', 'Samsung')->assertJsonPath('data.model', 'Giant-C');
        $this->assertDatabaseHas('mesins', ['id' => $id, 'merek' => 'Samsung', 'model' => 'Giant-C']);

        $inventory = ['jenis_mesin' => 'pengering', 'kapasitas_kg' => '12.50', 'status_operasional' => 'perawatan'];
        $this->patchJson('/api/mesins/'.$id, $inventory)
            ->assertOk()
            ->assertJsonPath('data.jenis_mesin', 'pengering')
            ->assertJsonPath('data.kapasitas_kg', '12.50')
            ->assertJsonPath('data.status_operasional', 'perawatan');
        $this->getJson('/api/mesins/'.$id)->assertOk()->assertJsonFragment($inventory);
    }
}
