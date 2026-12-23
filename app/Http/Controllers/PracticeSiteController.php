<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ProvidesPublicData;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PracticeSiteController extends Controller
{
    use ProvidesPublicData;

    public function index(Request $request): View
    {
        $programs = $this->studyPrograms();
        $selected = (string) $request->query('prodi', 'semua');
        $search = trim((string) $request->query('cari', ''));

        $sites = collect($this->sitesWithPrograms($this->practiceSites(), $programs))
            ->filter(fn ($site) => $selected === 'semua' || in_array($selected, $site['programs'], true))
            ->filter(fn ($site) => $search === '' || stripos($site['name'].' '.$site['city'].' '.$site['category'], $search) !== false)
            ->values();

        return view('lahan-praktik.index', [
            'sites' => $sites->all(),
            'programs' => $programs,
            'selectedProgram' => $selected,
            'search' => $search,
            'totalSites' => count($this->practiceSites()),
        ]);
    }

    public function show(string $slug): View
    {
        $programs = $this->studyPrograms();
        $sites = $this->sitesWithPrograms($this->practiceSites(), $programs);
        $site = collect($sites)->firstWhere('slug', $slug);
        abort_if($site === null, 404);

        $related = collect($sites)
            ->where('slug', '!=', $slug)
            ->filter(fn ($item) => array_intersect($item['programs'], $site['programs']) !== [])
            ->take(3)
            ->values()
            ->all();

        return view('lahan-praktik.show', [
            'site' => $site,
            'relatedSites' => $related,
        ]);
    }
}
