<?php

namespace Tests\Feature\Api\V1;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = Admin::create([
            'firstname' => 'testname',
            'lastname' => 'testname',
            'email' => 'test@email.com',
            'isAdmin' => true,
            'password' => Hash::make('password123')
        ]);
    }

    public function test_that_login_is_success(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/login', [
            'email' => $this->admin->email,
            'password' => 'password123'
        ]);
        $response->assertStatus(200);
        $response->assertCookie('token');
        $response->assertCookie('refreshToken');
        $response->assertJsonFragment(['id' => $this->admin->adminID]);
    }

    public function test_that_login_is_failed(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/login', [
            'email' => $this->admin->email,
            'password' => 'fakePassword'
        ]);
        $response->assertStatus(401);
    }

    public function test_that_logout_is_success(): void
    {
        $token = auth('api')->login($this->admin);

        $response = $this->postJson('/api/v1/jwt/admin/logout', [], [
            'Authorization' => 'Bearer gg' . $token,
        ]);

        $response->assertStatus(200);
        $response->assertCookieExpired('token');
        $response->assertCookieExpired('refreshToken');
    }

    public function test_that_logout_handle_missing_token(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/logout');
        $response->assertStatus(401);
    }

    public function test_that_logout_is_failed(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/logout', [], [
            'Authorization' => 'Bearer ' . 'abcdefg.hijklm.nopqrst', // fake Token
        ]);
        $response->assertStatus(401);
    }
}
