<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentCarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        foreach (['RC01' => 400000, 'RC02' => 300000, 'RC03' => 200000] as $code => $rate) {
            Car::forceCreate([
                'code' => $code, 'plate_no' => $code, 'model' => 'Test',
                'seats' => 5, 'transmission' => 'A', 'daily_rate' => $rate,
                'is_active' => $code !== 'RC03',
            ]);
        }
    }

    public function test_customer_registration_and_catalog(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('/daftar');
        $this->get('/daftar')->assertOk()->assertSee('password_confirmation')->assertDontSee('name="role"', false);
        $data = ['name' => 'Test', 'email' => 'test@example.test', 'password' => 'testpass', 'role' => 'admin'];
        $this->post('/daftar', $data + ['password_confirmation' => 'mismatch'])->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->post('/daftar', $data + ['password_confirmation' => 'testpass'])->assertRedirect('/pelanggan');
        $this->get('/login')->assertRedirect('/pelanggan');
        $this->get('/pelanggan')->assertOk()->assertSeeInOrder(['RC02', 'RC01'])->assertDontSee('RC03');
        $this->get('/admin')->assertForbidden();
        $this->post('/keluar')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_login_and_fleet(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->get('/daftar')->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSeeInOrder(['RC01', 'RC02', 'RC03', 'Nonaktif']);
        $this->get('/pelanggan')->assertForbidden();
        $this->post('/keluar')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }
}
