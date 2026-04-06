<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donation extends Model
{
    protected $fillable = [
        'donor_id',
        'donation_date',
        'total_books',
        'description',
        'acknowledgment_sent',
        'acknowledgment_date',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'donation_date' => 'date',
            'acknowledgment_date' => 'date',
            'acknowledgment_sent' => 'boolean',
        ];
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function receivedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function bookCopies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }
}
