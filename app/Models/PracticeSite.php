<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PracticeSite extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'name', 'type', 'category', 'city', 'address', 'description', 'units', 'quota', 'status', 'mou_until', 'image', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'units' => 'array',
            'mou_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class)->withTimestamps();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
