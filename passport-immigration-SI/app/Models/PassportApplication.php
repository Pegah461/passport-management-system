<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PassportApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'application_number',
        'type',
        'status',
        'purpose',
        'urgency',
        'fee_amount',
        'fee_status',
        'payment_reference',
        'notes',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'fee_amount' => 'decimal:2',
    ];

    /**
     * Application belongs to applicant.
     */
    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }

    /**
     * Officer who reviewed application.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Supporting documents.
     */
    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }
}