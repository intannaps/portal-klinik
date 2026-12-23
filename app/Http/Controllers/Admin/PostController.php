<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class PostController extends CrudController
{
    protected string $modelClass = Post::class;

    protected string $routeName = 'admin.berita';

    protected string $title = 'Berita & Pengumuman';

    protected array $searchColumns = ['title', 'excerpt'];

    protected array $columns = [
        ['key' => 'title', 'label' => 'Judul'],
        ['key' => 'type', 'label' => 'Jenis'],
        ['key' => 'status', 'label' => 'Status'],
        ['key' => 'author.name', 'label' => 'Penulis'],
    ];

    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul'],
        ['name' => 'slug', 'label' => 'Slug (kosongkan untuk otomatis)'],
        ['name' => 'type', 'label' => 'Jenis', 'type' => 'select', 'options' => ['berita' => 'Berita', 'pengumuman' => 'Pengumuman']],
        ['name' => 'category', 'label' => 'Kategori'],
        ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draf', 'published' => 'Terbit']],
        ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'datetime'],
        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea'],
        ['name' => 'content', 'label' => 'Isi (satu paragraf per baris)', 'type' => 'lines'],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'image'],
    ];

    protected bool $hasImage = true;

    protected ?string $slugFrom = 'title';

    protected ?string $imageDirectory = 'posts';

    public function store(PostRequest $request): \Illuminate\Http\RedirectResponse
    {
        return $this->performStore($request);
    }

    public function update(PostRequest $request, string $id): \Illuminate\Http\RedirectResponse
    {
        return $this->performUpdate($request, $id);
    }

    protected function prepareData(FormRequest $request, ?Model $model = null): array
    {
        $data = parent::prepareData($request, $model);

        if ($model === null) {
            $data['author_id'] = auth()->id();
        }

        if (empty($data['published_at']) && ($data['status'] ?? null) === 'published') {
            $data['published_at'] = now();
        }

        return $data;
    }
}
