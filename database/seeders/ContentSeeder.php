<?php

namespace Database\Seeders;

use App\Enums\EnrollmentStatus;
use App\Enums\PostStatus;
use App\Enums\SessionMode;
use App\Enums\SessionStatus;
use App\Enums\TrainingStatus;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\Post;
use App\Models\Session;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    /**
     * Seed real-ish content for demo.
     */
    public function run(): void
    {
        $categories = Category::query()->count() ? Category::all() : collect([
            ['name_fr' => 'Marketing Digital', 'name_en' => 'Digital Marketing'],
            ['name_fr' => 'Développement Web', 'name_en' => 'Web Development'],
            ['name_fr' => 'Développement Digital', 'name_en' => 'Digital Development'],
            ['name_fr' => 'Design UI/UX', 'name_en' => 'UI/UX Design'],
            ['name_fr' => 'Data & Analytics', 'name_en' => 'Data & Analytics'],
            ['name_fr' => 'Gestion de Projet', 'name_en' => 'Project Management'],
            ['name_fr' => 'Cybersécurité', 'name_en' => 'Cybersecurity'],
        ])->map(function ($row) {
            $row['slug_fr'] = \Illuminate\Support\Str::slug($row['name_fr']);
            $row['slug_en'] = \Illuminate\Support\Str::slug($row['name_en']);
            return Category::create($row);
        });

        $trainings = [
            [
                'category' => 'Marketing Digital',
                'title_fr' => 'Marketing Digital Avancé',
                'title_en' => 'Advanced Digital Marketing',
                'short_description_fr' => 'Stratégies de croissance, acquisition et conversion.',
                'short_description_en' => 'Growth, acquisition, and conversion strategies.',
                'description_fr' => 'SEO, SEA, social ads, email marketing et analytics. Cas réels, KPIs, et plans d’action.',
                'description_en' => 'SEO, SEA, social ads, email marketing, and analytics. Real cases, KPIs, and action plans.',
                'level' => 'advanced',
            ],
            [
                'category' => 'Développement Web',
                'title_fr' => 'Laravel 10 de A à Z',
                'title_en' => 'Laravel 10 From Zero to Hero',
                'short_description_fr' => 'Construire des apps robustes avec Laravel 10.',
                'short_description_en' => 'Build robust apps with Laravel 10.',
                'description_fr' => 'Routing, MVC, Eloquent, API, authentification et bonnes pratiques.',
                'description_en' => 'Routing, MVC, Eloquent, API, authentication, and best practices.',
                'level' => 'intermediate',
            ],
            [
                'category' => 'Développement Digital',
                'title_fr' => 'Développement Digital Full Stack',
                'title_en' => 'Full-Stack Digital Development',
                'short_description_fr' => 'Front, back, API et déploiement moderne.',
                'short_description_en' => 'Front-end, back-end, APIs, and modern deployment.',
                'description_fr' => 'HTML/CSS, JS, API REST, bases de données, et mise en production.',
                'description_en' => 'HTML/CSS, JS, REST APIs, databases, and production deployment.',
                'level' => 'intermediate',
            ],
            [
                'category' => 'Développement Digital',
                'title_fr' => 'JavaScript Avancé & APIs',
                'title_en' => 'Advanced JavaScript & APIs',
                'short_description_fr' => 'ES6+, async, fetch, et bonnes pratiques.',
                'short_description_en' => 'ES6+, async, fetch, and best practices.',
                'description_fr' => 'Promesses, async/await, design d’API, pagination et sécurité.',
                'description_en' => 'Promises, async/await, API design, pagination, and security.',
                'level' => 'advanced',
            ],
            [
                'category' => 'Développement Digital',
                'title_fr' => 'Laravel & Vue.js Pro',
                'title_en' => 'Laravel & Vue.js Pro',
                'short_description_fr' => 'SPA moderne avec API Laravel + Vue.',
                'short_description_en' => 'Modern SPA with Laravel API + Vue.',
                'description_fr' => 'Auth, roles, components, state management, et tests.',
                'description_en' => 'Auth, roles, components, state management, and tests.',
                'level' => 'advanced',
            ],
            [
                'category' => 'Design UI/UX',
                'title_fr' => 'UX Research & Product Design',
                'title_en' => 'UX Research & Product Design',
                'short_description_fr' => 'Méthodes UX, wireframes et prototypes.',
                'short_description_en' => 'UX methods, wireframes, and prototypes.',
                'description_fr' => 'Personas, parcours, tests utilisateurs, Figma et design system.',
                'description_en' => 'Personas, journeys, usability tests, Figma, and design systems.',
                'level' => 'intermediate',
            ],
            [
                'category' => 'Data & Analytics',
                'title_fr' => 'Data Analytics avec Power BI',
                'title_en' => 'Data Analytics with Power BI',
                'short_description_fr' => 'Tableaux de bord et data storytelling.',
                'short_description_en' => 'Dashboards and data storytelling.',
                'description_fr' => 'Modélisation, DAX, visualisations, et partage de rapports.',
                'description_en' => 'Modeling, DAX, visualizations, and report sharing.',
                'level' => 'beginner',
            ],
            [
                'category' => 'Gestion de Projet',
                'title_fr' => 'Scrum Master Certifié',
                'title_en' => 'Certified Scrum Master',
                'short_description_fr' => 'Maîtriser Scrum et faciliter l’équipe.',
                'short_description_en' => 'Master Scrum and facilitate the team.',
                'description_fr' => 'Rôles, cérémonies, backlog, et indicateurs agiles.',
                'description_en' => 'Roles, ceremonies, backlog, and agile metrics.',
                'level' => 'beginner',
            ],
            [
                'category' => 'Cybersécurité',
                'title_fr' => 'Fondamentaux de la Cybersécurité',
                'title_en' => 'Cybersecurity Fundamentals',
                'short_description_fr' => 'Comprendre les menaces et se protéger.',
                'short_description_en' => 'Understand threats and protect systems.',
                'description_fr' => 'Phishing, réseaux, bonnes pratiques, et gestion des risques.',
                'description_en' => 'Phishing, networks, best practices, and risk management.',
                'level' => 'beginner',
            ],
        ];

        foreach ($trainings as $item) {
            $category = $categories->firstWhere('name_fr', $item['category']);
            $titleFr = $item['title_fr'];
            $titleEn = $item['title_en'];

            Training::firstOrCreate(
                [
                    'slug_fr' => \Illuminate\Support\Str::slug($titleFr),
                    'slug_en' => \Illuminate\Support\Str::slug($titleEn),
                ],
                [
                    'category_id' => $category?->id ?? $categories->first()->id,
                    'title_fr' => $titleFr,
                    'title_en' => $titleEn,
                    'short_description_fr' => $item['short_description_fr'],
                    'short_description_en' => $item['short_description_en'],
                    'description_fr' => $item['description_fr'],
                    'description_en' => $item['description_en'],
                    'image_path' => null,
                    'price' => rand(500, 2200),
                    'duration_hours' => rand(8, 30),
                    'level' => $item['level'],
                    'status' => TrainingStatus::Published->value,
                    'published_at' => now()->subDays(rand(1, 30)),
                    'seo_title_fr' => null,
                    'seo_title_en' => null,
                    'meta_description_fr' => null,
                    'meta_description_en' => null,
                ]
            );
        }

        $trainer = User::role('Formateur')->first() ?? User::factory()->create([
            'name' => 'AYA AIT OUFQIR',
            'email' => 'aya.aitoufquir@example.com',
        ]);
        if (! $trainer->hasRole('Formateur')) {
            $trainer->assignRole('Formateur');
        }

        if (Session::query()->count() === 0) {
            Training::query()->take(6)->get()->each(function ($training) use ($trainer) {
                Session::factory()->count(2)->create([
                    'training_id' => $training->id,
                    'trainer_id' => $trainer->id,
                    'mode' => SessionMode::InPerson->value,
                    'status' => SessionStatus::Open->value,
                ]);
            });
        }

        $participant = User::role('Participant')->first() ?? User::factory()->create([
            'name' => 'Participant Demo',
            'email' => 'participant@example.com',
        ]);
        if (! $participant->hasRole('Participant')) {
            $participant->assignRole('Participant');
        }

        if (Enrollment::query()->count() === 0) {
            $session = Session::query()->first();
            if ($session) {
                Enrollment::create([
                    'user_id' => $participant->id,
                    'session_id' => $session->id,
                    'reference' => Str::upper(Str::random(10)),
                    'status' => EnrollmentStatus::Confirmed->value,
                    'note' => 'Inscription de démonstration',
                    'confirmed_at' => now(),
                ]);
            }
        }

        if (Post::query()->count() === 0) {
            $authorId = User::query()->first()->id;
            $posts = [
                ['title_fr' => 'Pourquoi investir dans la formation digitale ?', 'title_en' => 'Why invest in digital training?'],
                ['title_fr' => '5 erreurs fréquentes en gestion de projet', 'title_en' => '5 common project management mistakes'],
                ['title_fr' => 'Les bases du SEO en 2026', 'title_en' => 'SEO basics in 2026'],
                ['title_fr' => 'Design UI/UX: tendances et bonnes pratiques', 'title_en' => 'UI/UX design: trends and best practices'],
                ['title_fr' => 'Power BI: transformer vos données en décisions', 'title_en' => 'Power BI: turn data into decisions'],
                ['title_fr' => 'Sécuriser ses comptes: checklist rapide', 'title_en' => 'Account security: quick checklist'],
            ];

            foreach ($posts as $post) {
                $titleFr = $post['title_fr'];
                $titleEn = $post['title_en'];

                Post::create([
                    'category_id' => $categories->first()->id,
                    'author_id' => $authorId,
                    'title_fr' => $titleFr,
                    'title_en' => $titleEn,
                    'slug_fr' => \Illuminate\Support\Str::slug($titleFr),
                    'slug_en' => \Illuminate\Support\Str::slug($titleEn),
                    'content_fr' => 'Contenu professionnel pour démonstration. ' . $titleFr . '.',
                    'content_en' => 'Professional demo content. ' . $titleEn . '.',
                    'status' => PostStatus::Published->value,
                    'published_at' => now()->subDays(rand(1, 30)),
                    'seo_title_fr' => null,
                    'seo_title_en' => null,
                    'meta_description_fr' => null,
                    'meta_description_en' => null,
                ]);
            }
        }

        if (ContactMessage::query()->count() === 0) {
            ContactMessage::factory()->count(3)->create();
        }

        if (Announcement::query()->count() === 0) {
            $announcements = [
                [
                    'locale' => 'fr',
                    'message' => 'Nouveau calendrier des sessions publié. Réservez vite votre place.',
                ],
                [
                    'locale' => 'fr',
                    'message' => 'Offre limitée: -20% sur les formations Data & Analytics jusqu’à fin du mois.',
                ],
                [
                    'locale' => 'en',
                    'message' => 'New session schedule is live. Reserve your seat today.',
                ],
                [
                    'locale' => 'en',
                    'message' => 'Limited offer: 20% off Data & Analytics trainings until month end.',
                ],
            ];

            foreach ($announcements as $announcement) {
                Announcement::create([
                    'locale' => $announcement['locale'],
                    'message' => $announcement['message'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
