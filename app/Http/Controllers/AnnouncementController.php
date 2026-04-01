<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function store(Request $request, string $locale): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        Announcement::create([
            'locale' => $locale,
            'message' => $validated['message'],
            'is_active' => true,
        ]);

        return back()->with('status', $locale === 'fr'
            ? 'Annonce ajoutée.'
            : 'Announcement added.');
    }

    public function update(Request $request, string $locale, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        if ($announcement->locale !== $locale) {
            abort(404);
        }

        $announcement->update([
            'message' => $validated['message'],
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('status', $locale === 'fr'
            ? 'Annonce mise à jour.'
            : 'Announcement updated.');
    }

    public function destroy(string $locale, Announcement $announcement): RedirectResponse
    {
        if ($announcement->locale !== $locale) {
            abort(404);
        }

        $announcement->delete();

        return back()->with('status', $locale === 'fr'
            ? 'Annonce supprimée.'
            : 'Announcement deleted.');
    }
}
