<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\PresentsPublicContent;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PracticeSiteController extends Controller
{
    use PresentsPublicContent;

    public function index(Request $request): View
    {
        $selected = (string) $request->query('prodi', 'semua');
        $search = trim((string) $request->query('cari', ''));

        $sites = PracticeSite::active()->ordered()->with('studyPrograms')
            ->when($selected !== 'semua', fn ($q) => $q->whereHas('studyPrograms', fn ($w) => $w->where('study_programs.slug', $selected)))
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->whereLike('name', "%{$search}%")->orWhereLike('city', "%{$search}%")->orWhereLike('category', "%{$search}%")))
            ->get()
            ->map(fn (PracticeSite $site) => $this->presentedSite($site))
            ->all();

        return view('lahan-praktik.index', [
            'sites' => $sites,
            'programs' => StudyProgram::active()->ordered()->get(),
            'selectedProgram' => $selected,
            'search' => $search,
            'totalSites' => PracticeSite::active()->count(),
        ]);
    }

    public function show(string $slug): View
    {
        $site = PracticeSite::active()->with('studyPrograms')->where('slug', $slug)->first();
        abort_if($site === null, 404);

        $programIds = $site->studyPrograms->pluck('id');

        $relatedSites = PracticeSite::active()->ordered()->with('studyPrograms')
            ->where('slug', '!=', $slug)
            ->whereHas('studyPrograms', fn ($q) => $q->whereIn('study_programs.id', $programIds))
            ->take(3)->get()
            ->map(fn (PracticeSite $item) => $this->presentedSite($item))
            ->all();

        return view('lahan-praktik.show', [
            'site' => $this->presentedSite($site),
            'relatedSites' => $relatedSites,
        ]);
    }
}
