<?php

namespace Tests\Feature\Api\v1;

use App\Models\Admin;
use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private string $adminToken;
    private string $nonAdminToken;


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

        $nonAdmin = Admin::create([
            'firstname' => 'testname',
            'lastname' => 'testname',
            'email' => 'testnotadmin@email.com',
            'isAdmin' => false,
            'password' => Hash::make('password123notadmin'),
        ]);

        $this->adminToken = auth('api')->fromUser($admin);
        $this->nonAdminToken = auth('api')->fromUser($nonAdmin);
    }

    // store Methode
    public function test_admin_can_create_an_article(): void
    {
        $articleData = Article::factory()->make()->toArray();

        $response = $this->postJson('/api/v1/jwt/admin/articles', $articleData, [
            'Authorization' => 'Bearer ' . $this->adminToken
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'title' => $articleData['title'],
            'category' => $articleData['category'],
        ]);

        $article = $response->json('data');
        $this->assertDatabaseHas('articles', [
            'articleID' => $article['id'],
            'title' => $article['title'],
            'category' => $article['category'],
        ]);
    }

    public function test_non_admin_cannot_create_an_article(): void
    {
        $articleData = Article::factory()->make()->toArray();

        $response = $this->postJson('/api/v1/jwt/admin/articles', $articleData, [
            'Authorization' => 'Bearer ' . $this->nonAdminToken
        ]);

        $response->assertStatus(403);
        // check the article is not created
        $this->assertDatabaseMissing('articles', [
            'title' => $articleData['title'],
            'category' => $articleData['category'],
        ]);
    }

    // update Methode
    public function test_admin_can_update_an_article(): void
    {
        $articleModel = Article::factory()->create();
        $payload = [
            'title' => 'this title is Updated'
        ];

        $response = $this->patchJson('/api/v1/jwt/admin/articles/' . $articleModel->articleID, $payload, [
            'Authorization' => 'Bearer ' . $this->adminToken
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $articleModel->articleID,
            'title' => $payload['title'],
            'category' => $articleModel->category,
        ]);

        $article = $response->json('data');
        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
            'title' => $payload['title'],
            'category' => $article->category,
        ]);
    }

    public function test_non_admin_cannot_update_an_article(): void
    {
        $article = Article::factory()->create();

        $payload = [
            'title' => 'this title is Updated'
        ];

        $response = $this->patchJson('/api/v1/jwt/admin/articles/' . $article->articleID, $payload, [
            'Authorization' => 'Bearer ' . $this->nonAdminToken
        ]);

        $response->assertStatus(403);
        // check is data is not updated
        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
            'title' => $article->title,
            'category' => $article->category,
        ]);
    }

    // delete Methode
    public function test_admin_can_delete_an_article(): void
    {
        $article = Article::factory()->create();

        $response = $this->deleteJson('/api/v1/jwt/admin/articles/' . $article->articleID, [], [
            'Authorization' => 'Bearer ' . $this->adminToken
        ]);

        $response->assertStatus(200);
        $this->assertSoftDeleted($article);
    }

    public function test_non_admin_cannot_delete_an_article(): void
    {
        $article = Article::factory()->create();

        $response = $this->deleteJson('/api/v1/jwt/admin/articles/' . $article->articleID, [], [
            'Authorization' => 'Bearer ' . $this->nonAdminToken
        ]);

        $response->assertStatus(403);

        // check is article not deleted
        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
            'title' => $article->title,
            'category' => $article->category,
            'deleted_at' => null,
        ]);
    }
}
