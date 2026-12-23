<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Post;
use App\Models\PracticeSite;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Storage;

trait PresentsPublicContent
{
    protected function publicImageUrl(?string $path): ?string
    {
        return $path ? Storage::disk((string) config('filesystems.default', 'public'))->url($path) : null;
    }

    protected function indonesianDateLabel(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $date->day.' '.$months[(int) $date->month].' '.$date->year;
    }

    protected function indonesianMonthYearLabel(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $months[(int) $date->month].' '.$date->year;
    }

    /** @return array<string, mixed> */
    protected function presentedPost(Post $post): array
    {
        $date = $post->published_at ?? $post->created_at;

        return array_merge($post->toArray(), [
            'author' => $post->author?->name ?? 'Redaksi',
            'date' => $date?->toDateString(),
            'date_label' => $this->indonesianDateLabel($date),
            'image' => $this->publicImageUrl($post->image),
            'content' => $post->content ?? [],
        ]);
    }

    /** @return array<string, mixed> */
    protected function presentedSite(PracticeSite $site): array
    {
        return array_merge($site->toArray(), [
            'mou_label' => $this->indonesianMonthYearLabel($site->mou_until),
            'image' => $this->publicImageUrl($site->image),
            'units' => $site->units ?? [],
            'program_details' => $site->relationLoaded('studyPrograms')
                ? $site->studyPrograms->map(fn ($program) => $program->toArray())->all()
                : [],
        ]);
    }
}
