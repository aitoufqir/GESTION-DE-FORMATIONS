# Gestion de Formations — Laravel 10

Plateforme bilingue (FR/EN) de gestion de formations: catégories, formations, sessions, inscriptions, blog, contact, API, rôles & permissions.

## Prérequis
- PHP 8.2+
- Composer
- MySQL
- Node.js & npm (pour les assets)

## Installation rapide
1. Installer les dépendances PHP:
```bash
composer install
```

2. Copier et configurer l'environnement:
```bash
copy .env.example .env
```
Configurer au minimum:
- `APP_URL`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

3. Générer la clé:
```bash
php artisan key:generate
```

4. Migrations + seeders:
```bash
php artisan migrate:fresh --seed
```

5. Assets front (optionnel):
```bash
npm install
npm run dev
```

6. Démarrer l'application:
```bash
php artisan serve
```

## Comptes de démo
Super Admin:
- Email: `admin@example.com`
- Password: `Password123!`

Formateur:
- Email: `trainer@example.com`

Participant:
- Email: `participant@example.com`

## Accès rapides
Admin:
- `/fr/admin/users`
- `/fr/admin/categories`
- `/fr/admin/trainings`
- `/fr/admin/sessions`
- `/fr/admin/enrollments`
- `/fr/admin/posts`

Public:
- `/fr/formations`
- `/fr/blog`
- `/fr/contact`

## API (Sanctum)
Public:
- `POST /api/login`
- `GET /api/trainings`
- `GET /api/trainings/{slug}`
- `GET /api/categories`

Protected (Bearer token):
- `GET /api/profile`
- `GET /api/enrollments`
- `POST /api/enrollments`

## Fonctionnalités clés
- Auth + Email Verification
- Rôles & permissions (Spatie)
- CRUDs complets (users, categories, trainings, sessions, enrollments, posts)
- Bilingue FR/EN avec routes locales
- SEO (meta + sitemap.xml + robots.txt)
- Contact AJAX + email
- Scheduler (rappels + archivage)
- API REST + Sanctum
- Factories + Seeders

## Commandes utiles
```bash
php artisan db:seed
php artisan app:send-session-reminders
php artisan app:archive-old-trainings
```
