<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    protected $fillable = [
        'book_copy_id',
        'borrower_type',
        'borrower_id',
        'loan_type',
        'borrowed_at',
        'due_date',
        'returned_at',
        'renewal_count',
        'last_renewed_at',
        'is_overdue',
        'overdue_days',
        'fine_amount',
        'fine_paid',
        'fine_paid_at',
        'borrowed_by',
        'returned_by',
        'notes',
        'school_year_id',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'datetime',
            'due_date' => 'date',
            'returned_at' => 'datetime',
            'last_renewed_at' => 'datetime',
            'fine_paid_at' => 'datetime',
            'is_overdue' => 'boolean',
            'fine_paid' => 'boolean',
            'fine_amount' => 'decimal:2',
        ];
    }

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class);
    }

    public function borrowedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrowed_by');
    }

    public function returnedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function borrower(): Student|User|null
    {
        return match ($this->borrower_type) {
            'student' => Student::find($this->borrower_id),
            'teacher' => User::find($this->borrower_id),
            default => null,
        };
    }

    public function isActive(): bool
    {
        return is_null($this->returned_at);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('returned_at');
    }

    public function scopeOverdue($query)
    {
        return $query->whereNull('returned_at')->where('is_overdue', true);
    }

    public function scopeReturned($query)
    {
        return $query->whereNotNull('returned_at');
    }
}
