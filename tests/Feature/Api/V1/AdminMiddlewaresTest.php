<?php

namespace Tests\Feature\Api\V1;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminMiddlewaresTest extends TestCase
{
    use RefreshDatabase;

    private string $token;

    public function setUp(): void
    {
        parent::setUp();

        $this->token = auth('api')->setTTL(1)->fromUser(Admin::create([
            'firstname' => 'testname',
            'lastname' => 'testname',
            'email' => 'test@email.com',
            'isAdmin' => true,
            'password' => Hash::make('password123')
        ]));
    }

    /*
      this checkTokenJWT for refreshToken,
      I use call() bc my frontEnd send me Token in cookies, and for other test i use Authorization Bearer bc auth:api has parser for all the options
    */

    public function test_that_checkTokenJWT_is_success(): void
    {
        $response = $this->call(
            'GET',
            '/api/v1/jwt/admin/refreshToken',
            [],
            ['refreshToken' => $this->token],
            [],
            ['HTTP_ACCEPT' => 'application/json']
        );
        $response->assertStatus(204);
        $response->assertCookie('token');
    }

    public function test_that_checkTokenJWT_handle_missing_token(): void
    {
        $response = $this->call(
            'GET',
            '/api/v1/jwt/admin/refreshToken',
            [],
            [], // cookies
            [],
            ['HTTP_ACCEPT' => 'application/json']
        );
        $response->assertStatus(401);
    }

    public function test_that_checkTokenJWT_has_expired_token(): void
    {
        $this->travel(2)->minutes();
        $response = $this->call(
            'GET',
            '/api/v1/jwt/admin/refreshToken',
            [],
            ['refreshToken' => $this->token],
            [],
            ['HTTP_ACCEPT' => 'application/json']
        );
        $response->assertStatus(401);
    }

    public function test_that_checkTokenJWT_is_failed(): void
    {
        $response = $this->call(
            'GET',
            '/api/v1/jwt/admin/refreshToken',
            [],
            ['refreshToken' => 'abcdef.ghijklmn.opqrstuv'],
            [],
            ['HTTP_ACCEPT' => 'application/json']
        );
        $response->assertStatus(401);
    }
}
