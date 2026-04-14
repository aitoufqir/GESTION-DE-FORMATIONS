<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Post;
use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, string $locale): View
    {
        $search = trim((string) $request->string('q'));

        $trainings = Training::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $posts = Post::query()
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $user = auth()->user();
        $canManageAnnouncements = $user
            && method_exists($user, 'hasAnyRole')
            && $user->hasAnyRole(['Super Admin', 'Admin']);
        $canDeleteAnnouncements = $user
            && method_exists($user, 'hasRole')
            && $user->hasAnyRole(['Super Admin', 'Admin']);

        $announcementsQuery = Announcement::query()
            ->where('locale', $locale)
            ->orderByDesc('created_at')
            ->take(5);

        if ($search !== '') {
            $announcementsQuery->where('message', 'like', '%' . $search . '%');
        }

        if (!$canManageAnnouncements) {
            $announcementsQuery->where('is_active', true);
        }

        $announcements = $announcementsQuery->get();

        $seoTitle = $locale === 'fr' ? 'Plateforme de Formations' : 'Training Platform';
        $metaDescription = $locale === 'fr'
            ? 'Formations professionnelles, sessions, inscriptions et blog.'
            : 'Professional trainings, sessions, enrollments, and blog.';

        return view('public.home', compact(
            'trainings',
            'posts',
            'announcements',
            'canManageAnnouncements',
            'canDeleteAnnouncements',
            'user',
            'locale',
            'search',
            'seoTitle',
            'metaDescription'
        ));
    }
}
