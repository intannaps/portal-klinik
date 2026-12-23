@extends('layouts.admin')

@section('title', ($model->exists ? 'Ubah ' : 'Tambah ').$title)

@section('content')
    <h1 class="font-display text-2xl font-bold sm:text-3xl">{{ $model->exists ? 'Ubah' : 'Tambah' }} {{ $title }}</h1>

    <form method="POST" action="{{ $model->exists ? route($routeName.'.update', $model) : route($routeName.'.store') }}" enctype="multipart/form-data" class="mt-6 rounded-md border border-outline-variant bg-surface-lowest p-6">
        @csrf
        @if ($model->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @foreach ($fields as $field)
                @php
                    $type = $field['type'] ?? 'text';
                    $name = $field['name'];
                    $inputName = $type === 'lines' ? $name.'_text' : $name;
                    $raw = old($inputName, $model->{$name} ?? null);
                    if ($name === 'leader_name' || $name === 'leader_title' || $name === 'vision_title' || $name === 'vision' || $name === 'missions' || $name === 'values') {
                        $raw = old($inputName, data_get($model->meta, $name, $raw));
                    }
                    $value = is_array($raw) ? implode("\n", $raw) : $raw;
                    if ($type === 'datetime' && $value instanceof \DateTimeInterface) {
                        $value = $value->format('Y-m-d\TH:i');
                    } elseif ($type === 'date' && $value instanceof \DateTimeInterface) {
                        $value = $value->format('Y-m-d');
                    } elseif ($value instanceof \DateTimeInterface) {
                        $value = $value->format('Y-m-d\TH:i:s');
                    }
                    $inputClass = 'mt-1.5 w-full rounded border border-outline-variant bg-surface-lowest px-3.5 py-2.5 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none';
                @endphp

                <div @class(['md:col-span-2' => in_array($type, ['textarea', 'lines', 'image', 'programs'])])>
                    @if ($type === 'checkbox')
                        <label class="flex items-center gap-2 pt-7 text-sm font-semibold">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $model->{$name} ?? false)) class="rounded border-outline-variant text-primary focus:ring-primary">
                            {{ $field['label'] }}
                        </label>
                    @elseif ($type === 'programs')
                        <span class="text-sm font-semibold">{{ $field['label'] }}</span>
                        <div class="mt-2 flex flex-wrap gap-3">
                            @foreach ($programs ?? [] as $program)
                                <label class="flex items-center gap-2 rounded-full border border-outline-variant bg-surface-low px-3 py-1.5 text-sm">
                                    <input type="checkbox" name="{{ $name }}[]" value="{{ $program->id }}"
                                           @checked(in_array($program->id, old($name, $model->exists ? $model->studyPrograms->pluck('id')->all() : [])))
                                           class="rounded border-outline-variant text-primary focus:ring-primary">
                                    {{ $program->short_name ?: $program->name }}
                                </label>
                            @endforeach
                        </div>
                    @else
                        <label for="field-{{ $name }}" class="text-sm font-semibold">{{ $field['label'] }}</label>

                        @if ($type === 'textarea' || $type === 'lines')
                            <textarea id="field-{{ $name }}" name="{{ $inputName }}" rows="5" class="{{ $inputClass }}">{{ $value }}</textarea>
                        @elseif ($type === 'select')
                            <select id="field-{{ $name }}" name="{{ $name }}" class="{{ $inputClass }}">
                                @foreach ($field['options'] as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'image')
                            <input id="field-{{ $name }}" type="file" name="{{ $name }}" accept="image/png,image/jpeg,image/webp" class="{{ $inputClass }}">
                            @if (! empty($model->image))
                                <p class="mt-1.5 text-xs text-on-surface-variant">Gambar saat ini: <span class="font-mono">{{ $model->image }}</span></p>
                            @endif
                        @else
                            <input id="field-{{ $name }}" type="{{ $type }}" name="{{ $inputName }}" value="{{ $value }}" class="{{ $inputClass }}">
                        @endif
                    @endif

                    @error($inputName)
                        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                    @error($name)
                        <p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-outline-variant pt-6">
            <button type="submit" class="inline-flex items-center gap-1.5 rounded bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">
                <span class="material-symbols-outlined text-base" aria-hidden="true">save</span> Simpan
            </button>
            <a href="{{ route($routeName.'.index') }}" class="rounded border border-outline-variant px-5 py-2.5 text-sm font-semibold text-secondary hover:border-primary hover:text-primary">Batal</a>
        </div>
    </form>
@endsection
