<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PracticeSiteRequest;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class PracticeSiteController extends CrudController
{
    protected string $modelClass = PracticeSite::class;

    protected string $routeName = 'admin.lahan-praktik';

    protected string $title = 'Lahan Praktik Klinik';

    protected array $searchColumns = ['name', 'city', 'category'];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Nama Lahan'],
        ['key' => 'city', 'label' => 'Kota'],
        ['key' => 'quota', 'label' => 'Kuota'],
        ['key' => 'status', 'label' => 'Status'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Lahan Praktik'],
        ['name' => 'slug', 'label' => 'Slug (kosongkan untuk otomatis)'],
        ['name' => 'type', 'label' => 'Tipe'],
        ['name' => 'category', 'label' => 'Kategori'],
        ['name' => 'city', 'label' => 'Kota / Wilayah'],
        ['name' => 'address', 'label' => 'Alamat'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'units', 'label' => 'Unit Rotasi (satu per baris)', 'type' => 'lines'],
        ['name' => 'quota', 'label' => 'Kuota Mahasiswa', 'type' => 'number'],
        ['name' => 'status', 'label' => 'Status MoU'],
        ['name' => 'mou_until', 'label' => 'MoU Berlaku Hingga', 'type' => 'date'],
        ['name' => 'study_program_ids', 'label' => 'Program Studi', 'type' => 'programs'],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected bool $hasImage = true;

    protected ?string $slugFrom = 'name';

    protected ?string $imageDirectory = 'practice-sites';

    protected function formPrograms(Model $model): mixed
    {
        return StudyProgram::orderBy('sort_order')->orderBy('name')->get();
    }

    protected function prepareData(FormRequest $request, ?Model $model = null): array
    {
        $data = parent::prepareData($request, $model);
        unset($data['study_program_ids']);

        return $data;
    }

    protected function afterSave(Model $model, FormRequest $request): void
    {
        $model->studyPrograms()->sync($request->input('study_program_ids', []));
    }

    public function store(PracticeSiteRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(PracticeSiteRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
