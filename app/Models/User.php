<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'employee_id',
        'grade_level',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isLibrarian(): bool
    {
        return $this->role === 'librarian';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function borrowingsProcessed(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'borrowed_by');
    }

    public function returnsProcessed(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'returned_by');
    }

    public function scopeRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeTeachers($query)
    {
        return $query->where('role', 'teacher');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('employee_id', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%");
        });
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class, 'borrower_id')
            ->where('borrower_type', 'teacher');
    }

    public function getGradeLevelLabelAttribute(): ?string
    {
        if (! $this->grade_level) {
            return null;
        }

        return match ($this->grade_level) {
            'kinder' => 'Kindergarten',
            'grade_1' => 'Grade 1',
            'grade_2' => 'Grade 2',
            'grade_3' => 'Grade 3',
            'grade_4' => 'Grade 4',
            'grade_5' => 'Grade 5',
            'grade_6' => 'Grade 6',
            default => $this->grade_level,
        };
    }
}
