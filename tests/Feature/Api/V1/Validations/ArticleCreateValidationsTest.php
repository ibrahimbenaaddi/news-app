<?php

namespace Tests\Feature\Api\V1\Validations;

use App\Models\Admin;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticleCreateValidationsTest extends TestCase
{
    use RefreshDatabase;

    private array $payload;
    private string $token;


    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create([
            'firstname' => 'testname',
            'lastname' => 'testname',
            'email' => 'test@email.com',
            'isAdmin' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->payload = Article::factory()->make()->toArray();
        $this->token = auth('api')->fromUser($admin);
    }

    // title
    public function test_that_title_validated(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(201);
    }

    public function test_that_title_missing(): void
    {
        $filtered = Arr::except($this->payload, 'title');

        $response = $this->postJson('/api/v1/jwt/admin/articles', $filtered, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    public function test_that_title_over_100_char(): void
    {
        $this->payload['title'] = Str::random(101);
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    public function test_that_title_below_15_char(): void
    {
        $this->payload['title'] = Str::random(14);
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('title');
    }

    // body
    public function test_that_body_validated(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(201);
    }

    public function test_that_body_missing(): void
    {
        $filtered = Arr::except($this->payload, 'body');

        $response = $this->postJson('/api/v1/jwt/admin/articles', $filtered, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('body');
    }

    public function test_that_body_below_350_char(): void
    {
        $this->payload['body'] = Str::random(349);
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('body');
    }

    // category
    public function test_that_category_validated(): void
    {
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(201);
    }

    public function test_that_category_missing(): void
    {
        $filtered = Arr::except($this->payload, 'category');

        $response = $this->postJson('/api/v1/jwt/admin/articles', $filtered, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('category');
    }

    public function test_that_category_not_in_set(): void
    {
        $this->payload['category'] = 'this category not in set';
        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors('category');
    }

    // image
    public function test_that_image_is_validated(): void
    {
        Storage::fake('public');
        $this->payload['image'] = UploadedFile::fake()->image('article.jpg')->size(2048);

        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);

        $response->assertStatus(201);
    }

    public function test_that_image_mimes_nonvalid(): void
    {
        Storage::fake('public');
        $this->payload['image'] = UploadedFile::fake()->create('document', 3050, 'pdf');

        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('image');
    }

    public function test_that_image_over_size(): void
    {
        Storage::fake('public');
        $this->payload['image'] = UploadedFile::fake()->image('article.jpg')->size(5013);

        $response = $this->postJson('/api/v1/jwt/admin/articles', $this->payload, [
            'Authorization' => 'Bearer ' . $this->token,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('image');
    }
}
