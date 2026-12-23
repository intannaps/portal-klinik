<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;

class StudyProgramController extends CrudController
{
    protected string $modelClass = StudyProgram::class;

    protected string $routeName = 'admin.program-studi';

    protected string $title = 'Program Studi';

    protected array $searchColumns = ['name', 'short_name'];

    protected array $columns = [
        ['key' => 'name', 'label' => 'Nama'],
        ['key' => 'code', 'label' => 'Kode'],
        ['key' => 'is_active', 'label' => 'Aktif'],
    ];

    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Program Studi'],
        ['name' => 'slug', 'label' => 'Slug (kosongkan untuk otomatis)'],
        ['name' => 'short_name', 'label' => 'Nama Singkat'],
        ['name' => 'code', 'label' => 'Kode'],
        ['name' => 'icon', 'label' => 'Ikon (Material Symbols)'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'competencies', 'label' => 'Kompetensi (satu per baris)', 'type' => 'lines'],
        ['name' => 'careers', 'label' => 'Prospek Karier (satu per baris)', 'type' => 'lines'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    protected ?string $slugFrom = 'name';

    public function store(StudyProgramRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(StudyProgramRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }
}
