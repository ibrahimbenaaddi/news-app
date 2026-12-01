<?php

namespace Tests\Feature\Api\V1;

use App\Models\Article;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleDatabaseTest extends TestCase
{
    use RefreshDatabase;

    private Collection $articles;

    protected function setUp(): void
    {
        parent::setUp();

        $this->articles = Article::factory(5)->create();
    }

    public function test_read_article_in_db(): void
    {
        $article = $this->articles->firstOrFail();
        $this->assertDatabaseCount('articles', 5);
        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
        ]);
    }

    public function test_create_article_in_db(): void
    {
        $article = Article::factory()->create();

        $this->assertModelExists($article);
        
        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
            'title' => $article->title,
        ]);
    }

    public function test_update_article_in_db(): void
    {
        $article = $this->articles->firstOrFail();

        $payload = [
            'title' => 'the title updated',
        ];

        $article->update($payload);

        $this->assertDatabaseHas('articles', [
            'articleID' => $article->articleID,
            'title' => $payload['title'],
        ]);

    }

    public function test_delete_article_in_db()
    {
        $article = $this->articles->firstOrFail();

        $article->delete();

        $this->assertSoftDeleted($article);
    }
}
