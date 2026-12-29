<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'developper-ses-premieres-competences-web',
                'title' => 'Développer ses premières compétences Web',
                'excerpt' => 'Découvrir les bases du développement Web à travers un parcours progressif.',
                'content' => 'HTML, CSS, JavaScript et les outils du développeur permettent de construire les premières interfaces. Ce parcours conseille de pratiquer régulièrement sur des projets simples.',
                'author_name' => 'Youssef',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'slug' => 'reussir-son-premier-projet-laravel',
                'title' => 'Réussir son premier projet Laravel',
                'excerpt' => 'Une méthode claire pour organiser une application Laravel.',
                'content' => 'Un projet Laravel devient plus simple à maintenir lorsque les routes, les contrôleurs, les modèles et les vues suivent une organisation cohérente.',
                'author_name' => 'Sara',
                'reading_time' => 6,
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
            [
                'slug' => 'bien-concevoir-une-base-de-donnees',
                'title' => 'Bien concevoir une base de données',
                'excerpt' => 'Identifier les entités, les relations et les contraintes avant l’implémentation.',
                'content' => 'La modélisation UML et les migrations permettent de documenter les données du projet et de garder des structures identiques entre les développeurs.',
                'author_name' => 'Amine',
                'reading_time' => 5,
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'preparer-sa-revue-de-sprint',
                'title' => 'Préparer sa revue de Sprint',
                'excerpt' => 'Présenter une fonctionnalité terminée et recueillir des retours utiles.',
                'content' => 'Une revue de Sprint prépare une démonstration centrée sur la valeur livrée. Les participants vérifient les critères d’acceptation et proposent des améliorations.',
                'author_name' => 'Karim',
                'reading_time' => 3,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'slug' => 'adopter-les-bonnes-pratiques-du-git',
                'title' => 'Adopter les bonnes pratiques du Git',
                'excerpt' => 'Travailler efficacement avec les branches, les commits et les revues de code.',
                'content' => 'Des branches dédiées et des messages de commit explicites rendent les changements faciles à suivre et facilitent la collaboration dans une équipe.',
                'author_name' => 'Sara',
                'reading_time' => 4,
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'slug' => 'article-brouillon-en-cours',
                'title' => 'Article brouillon en cours',
                'excerpt' => 'Ce contenu n’est pas encore disponible aux visiteurs.',
                'content' => 'Cet article sert de jeu de données pour vérifier que les articles non publiés ne sont pas présentés comme disponibles.',
                'author_name' => 'Youssef',
                'reading_time' => 2,
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(
                ['slug' => $article['slug']],
                $article,
            );
        }
    }
}
