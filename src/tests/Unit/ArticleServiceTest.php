<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_published_articles_from_newest_to_oldest(): void
    {
        Article::factory()->create([
            'title' => 'Older article',
            'published_at' => now()->subDays(2),
        ]);
        Article::factory()->create([
            'title' => 'Draft article',
            'is_published' => false,
            'published_at' => null,
        ]);
        Article::factory()->create([
            'title' => 'Newest article',
            'published_at' => now(),
        ]);

        $articles = app(ArticleService::class)->listPublishedArticles();

        $this->assertCount(2, $articles);
        $this->assertSame('Newest article', $articles->first()->title);
    }

    public function test_it_returns_a_published_article_or_fails_for_an_inaccessible_article(): void
    {
        $published = Article::factory()->create();
        $draft = Article::factory()->draft()->create();
        $service = app(ArticleService::class);

        $this->assertSame($published->id, $service->getPublishedArticleOrFail($published->id)->id);

        $this->expectException(ModelNotFoundException::class);
        $service->getPublishedArticleOrFail($draft->id);
    }

    public function test_it_calculates_reading_time_with_a_one_minute_minimum(): void
    {
        $service = app(ArticleService::class);

        $this->assertSame(1, $service->calculateReadingTime('Un texte court de test'));
        $this->assertSame(2, $service->calculateReadingTime(str_repeat('mot ', 201)));
    }
}
