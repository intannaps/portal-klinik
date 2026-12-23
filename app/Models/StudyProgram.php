<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug', 'name', 'short_name', 'code', 'description', 'competencies', 'careers', 'icon', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'competencies' => 'array',
            'careers' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function practiceSites(): BelongsToMany
    {
        return $this->belongsToMany(PracticeSite::class)->withTimestamps();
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
