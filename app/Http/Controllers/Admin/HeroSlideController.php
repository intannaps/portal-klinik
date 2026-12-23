<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;

class HeroSlideController extends CrudController
{
    protected string $modelClass = HeroSlide::class;

    protected string $routeName = 'admin.slide-hero';

    protected string $title = 'Hero Slider';

    protected array $searchColumns = ['title'];

    protected array $columns = [
        ['key' => 'title', 'label' => 'Judul'],
        ['key' => 'sort_order', 'label' => 'Urutan'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'primary_text', 'label' => 'Teks Tombol Utama'],
        ['name' => 'primary_url', 'label' => 'URL Tombol Utama'],
        ['name' => 'secondary_text', 'label' => 'Teks Tombol Kedua'],
        ['name' => 'secondary_url', 'label' => 'URL Tombol Kedua'],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected bool $hasImage = true;

    protected ?string $imageDirectory = 'hero-slides';

    public function store(HeroSlideRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(HeroSlideRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
