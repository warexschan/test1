<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Article;
use App\Models\News;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        // создаём тестовые статьи и новости
        $articles = Article::factory()->count(2)->create();
        $news = News::factory()->count(2)->create();

        // добавляем по 5 отзывов на первую статью
        Review::factory()->count(5)->create([
            'reviewable_id' => $articles->first()->id,
            'reviewable_type' => Article::class,
        ]);

        // добавляем по 5 отзывов на первую новость
        Review::factory()->count(5)->create([
            'reviewable_id' => $news->first()->id,
            'reviewable_type' => News::class,
        ]);
    }
}
