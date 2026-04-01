<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\PostPublicController;
use App\Http\Controllers\Public\TrainingPublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/fr');

Route::prefix('{locale}')
    ->where(['locale' => 'fr|en'])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');

        Route::middleware('auth')->group(function () {
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });

        Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
        Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

        Route::get('/formations', [TrainingPublicController::class, 'index'])->name('public.trainings.index');
        Route::get('/formations/{slug}', [TrainingPublicController::class, 'show'])->name('public.trainings.show');
        Route::get('/trainings', [TrainingPublicController::class, 'index'])->name('public.trainings.index.en');
        Route::get('/trainings/{slug}', [TrainingPublicController::class, 'show'])->name('public.trainings.show.en');

        Route::get('/blog', [PostPublicController::class, 'index'])->name('public.posts.index');
        Route::get('/blog/{slug}', [PostPublicController::class, 'show'])->name('public.posts.show');

        Route::middleware(['auth', 'verified', 'role:Super Admin|Admin'])->group(function () {
            Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
            Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        });

        Route::middleware(['auth', 'verified', 'role:Super Admin'])->group(function () {
            Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        });

        Route::prefix('admin')
            ->middleware(['auth', 'verified', 'role:Super Admin|Admin'])
            ->name('admin.')
            ->group(function () {
                Route::resource('users', UserController::class)->except(['show']);
                Route::resource('categories', CategoryController::class)->except(['show']);
                Route::resource('trainings', TrainingController::class)->except(['show']);
                Route::resource('sessions', SessionController::class)->except(['show']);
                Route::resource('enrollments', EnrollmentController::class)->except(['show']);
                Route::resource('posts', PostController::class)->except(['show']);
            });

        require __DIR__.'/auth.php';
    });

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
