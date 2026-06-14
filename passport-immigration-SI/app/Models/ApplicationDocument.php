<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'passport_application_id',
        'document_type',
        'file_path',
        'original_filename',
    ];

    /**
     * Document belongs to passport application.
     */
    public function passportApplication(): BelongsTo
    {
        return $this->belongsTo(PassportApplication::class);
    }
}