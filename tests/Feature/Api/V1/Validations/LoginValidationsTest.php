<?php

namespace Tests\Feature\Api\V1\Validations;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginValidationsTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;
    private array $credentials;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::create([
            'firstname' => 'testname',
            'lastname' => 'testname',
            'email' => 'test@email.com',
            'isAdmin' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->credentials = [
            'email' => $this->admin->email,
            'password' => 'password123',
        ];
    }

    public function test_email_and_password_is_validated(): void
    {

        $response = $this->postJson('/api/v1/jwt/admin/login', $this->credentials);

        $response->assertStatus(200);
    }

    public function test_email_is_missing(): void
    {

        $filtered = Arr::except($this->credentials, 'email');

        $response = $this->postJson('/api/v1/jwt/admin/login', $filtered);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_email_dosnt_exists_in_admins(): void
    {
        $this->credentials['email'] = 'emaildosntexist@email';

        $response = $this->postJson('/api/v1/jwt/admin/login', $this->credentials);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_email_has_nonemail_format(): void
    {
        $this->credentials['email'] = 'emaildosntexist';

        $response = $this->postJson('/api/v1/jwt/admin/login', $this->credentials);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_password_is_missing(): void
    {

        $filtered = Arr::except($this->credentials, 'password');

        $response = $this->postJson('/api/v1/jwt/admin/login', $filtered);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('password');
    }
}
