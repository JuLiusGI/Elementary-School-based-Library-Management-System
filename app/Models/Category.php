<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'type',
        'code',
        'description',
        'display_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function booksAsSubject(): HasMany
    {
        return $this->hasMany(Book::class, 'subject_id');
    }

    public function booksAsGradeLevel(): HasMany
    {
        return $this->hasMany(Book::class, 'grade_level_id');
    }

    public function scopeSubjects($query)
    {
        return $query->where('type', 'subject')->orderBy('display_order');
    }

    public function scopeGradeLevels($query)
    {
        return $query->where('type', 'grade_level')->orderBy('display_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
