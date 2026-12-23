<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class PageController extends CrudController
{
    protected string $modelClass = Page::class;

    protected string $routeName = 'admin.halaman';

    protected string $title = 'Halaman (Sambutan & Visi Misi)';

    protected array $searchColumns = ['title'];

    protected array $columns = [
        ['key' => 'title', 'label' => 'Judul'],
        ['key' => 'slug', 'label' => 'Slug'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul'],
        ['name' => 'slug', 'label' => 'Slug (kosongkan untuk otomatis)'],
        ['name' => 'content', 'label' => 'Isi / Sambutan', 'type' => 'textarea'],
        ['name' => 'leader_name', 'label' => 'Nama Pimpinan'],
        ['name' => 'leader_title', 'label' => 'Jabatan Pimpinan'],
        ['name' => 'vision_title', 'label' => 'Judul Visi'],
        ['name' => 'vision', 'label' => 'Visi', 'type' => 'textarea'],
        ['name' => 'missions', 'label' => 'Misi (satu per baris)', 'type' => 'lines'],
        ['name' => 'values', 'label' => 'Nilai (satu per baris)', 'type' => 'lines'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected ?string $slugFrom = 'title';

    protected function prepareData(FormRequest $request, ?Model $model = null): array
    {
        $data = parent::prepareData($request, $model);

        $meta = $model->meta ?? [];
        foreach (['leader_name', 'leader_title', 'vision_title', 'vision', 'missions', 'values'] as $key) {
            if (array_key_exists($key, $data)) {
                $meta[$key] = $data[$key];
                unset($data[$key]);
            }
        }
        $data['meta'] = $meta;

        return $data;
    }

    protected function formPrograms(Model $model): mixed
    {
        return null;
    }

    public function store(PageRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(PageRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
