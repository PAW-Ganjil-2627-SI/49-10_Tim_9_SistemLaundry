<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class LaundryAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith([User::ROLE_ADMIN])]
    #[TestWith([User::ROLE_PEKERJA])]
    #[TestWith([User::ROLE_CUSTOMER])]
    public function test_each_role_can_log_in_and_out(string $role): void
    {
        $account = User::factory()->create(['role' => $role]);

        $this->post('/login', ['email' => $account->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($account);
        $this->get('/login')->assertRedirect('/dashboard');

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_invalid_login_does_not_create_a_session(): void
    {
        $account = User::factory()->create();

        $this->from('/login')->post('/login', ['email' => $account->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    public function test_public_registration_creates_a_customer_account_and_links_its_contact(): void
    {
        Customer::create([
            'nama_customer' => 'Pelanggan Lain',
            'no_hp' => '081200000001',
            'alamat' => 'Alamat pelanggan lain',
        ]);

        $this->post('/register', [
            'name' => 'Nadia Putri',
            'email' => 'nadia@example.test',
            'password' => 'kata-sandi-nadia',
            'password_confirmation' => 'kata-sandi-nadia',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'nadia@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertTrue(Hash::check('kata-sandi-nadia', $user->password));
        $this->assertDatabaseHas('customer', [
            'user_id' => $user->id,
            'nama_customer' => 'Nadia Putri',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ]);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Data kontak saya')
            ->assertSee('081234567890')
            ->assertDontSee('Alamat pelanggan lain');
    }

    public function test_duplicate_email_and_mismatched_password_leave_registration_unfinished(): void
    {
        $account = User::factory()->create();

        $this->from('/register')->post('/register', [
            'name' => 'Nadia Putri',
            'email' => $account->email,
            'password' => 'kata-sandi-nadia',
            'password_confirmation' => 'tidak-sama',
            'no_hp' => '081234567890',
            'alamat' => 'Bandung',
        ])->assertRedirect('/register')->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseEmpty('customer');
    }

    public function test_registration_rejects_passwords_bcrypt_cannot_safely_store(): void
    {
        foreach (["kata\0sandi", str_repeat('é', 37)] as $password) {
            $this->from('/register')->post('/register', [
                'name' => 'Nadia Putri',
                'email' => 'nadia@example.test',
                'password' => $password,
                'password_confirmation' => $password,
                'no_hp' => '081234567890',
                'alamat' => 'Bandung',
            ])->assertRedirect('/register')->assertSessionHasErrors('password');
        }

        $this->assertGuest();
        $this->assertDatabaseEmpty('users');
        $this->assertDatabaseEmpty('customer');
    }
}
