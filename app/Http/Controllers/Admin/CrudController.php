<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $modelClass;

    protected string $routeName;

    protected string $title;

    /** @var string[] */
    protected array $searchColumns = ['name'];

    /** @var array<int, array{key:string,label:string}> */
    protected array $columns = [];

    /** @var array<int, array{name:string,label:string,type?:string,options?:array}> */
    protected array $fields = [];

    protected bool $hasImage = false;

    protected ?string $slugFrom = null;

    protected ?string $imageDirectory = null;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', $this->modelClass);

        $search = trim((string) $request->query('cari', ''));

        $rows = $this->modelClass::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    foreach ($this->searchColumns as $column) {
                        $q->orWhereLike($column, "%{$search}%");
                    }
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.crud.index', [
            'rows' => $rows,
            'columns' => $this->columns,
            'title' => $this->title,
            'routeName' => $this->routeName,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', $this->modelClass);

        return $this->formView(new $this->modelClass);
    }

    protected function performStore(FormRequest $request): RedirectResponse
    {
        $this->authorize('create', $this->modelClass);

        $model = $this->modelClass::create($this->prepareData($request));
        $this->afterSave($model, $request);

        return redirect()->route($this->routeName.'.index')
            ->with('success', $this->title.' berhasil dibuat.');
    }

    public function edit(string $id): View
    {
        $model = $this->modelClass::findOrFail($id);
        $this->authorize('update', $model);

        return $this->formView($model);
    }

    protected function performUpdate(FormRequest $request, string $id): RedirectResponse
    {
        $model = $this->modelClass::findOrFail($id);
        $this->authorize('update', $model);

        $data = $this->prepareData($request, $model);
        $oldImage = $model->image ?? null;
        $model->update($data);
        $this->afterSave($model, $request);

        if ($this->hasImage && isset($data['image']) && $oldImage && $oldImage !== $data['image']) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route($this->routeName.'.index')
            ->with('success', $this->title.' berhasil diperbarui.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $model = $this->modelClass::findOrFail($id);
        $this->authorize('delete', $model);

        if ($this->hasImage && ($model->image ?? null)) {
            $this->deleteImage($model->image);
        }

        $model->delete();

        return redirect()->route($this->routeName.'.index')
            ->with('success', $this->title.' berhasil dihapus.');
    }

    protected function formView(Model $model): View
    {
        return view('admin.crud.form', [
            'model' => $model,
            'fields' => $this->fields,
            'title' => $this->title,
            'routeName' => $this->routeName,
            'programs' => $this->formPrograms($model),
        ]);
    }

    /** @return mixed */
    protected function formPrograms(Model $model): mixed
    {
        return null;
    }

    protected function prepareData(FormRequest $request, ?Model $model = null): array
    {
        $data = $request->validated();

        foreach ($this->fields as $field) {
            if (($field['type'] ?? null) === 'lines') {
                $textKey = $field['name'].'_text';
                $data[$field['name']] = $this->linesToArray($data[$textKey] ?? null);
                unset($data[$textKey]);
            }
        }

        if ($this->slugFrom && empty($data['slug']) && ! empty($data[$this->slugFrom])) {
            $data['slug'] = Str::slug($data[$this->slugFrom]);
        }

        if (collect($this->fields)->contains(fn ($f) => ($f['name'] ?? null) === 'is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
        }

        if (array_key_exists('image', $data)) {
            unset($data['image']);
        }
        if ($this->hasImage && $request->hasFile('image')) {
            $data['image'] = $request->file('image')->store($this->imageDirectory ?? 'uploads', $this->uploadDisk());
        }

        return $data;
    }

    protected function afterSave(Model $model, FormRequest $request): void
    {
        //
    }

    /** @return string[] */
    protected function linesToArray(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: [])));
    }

    protected function uploadDisk(): string
    {
        return (string) config('filesystems.default', 'public');
    }

    protected function deleteImage(string $path): void
    {
        Storage::disk($this->uploadDisk())->delete($path);
    }
}
