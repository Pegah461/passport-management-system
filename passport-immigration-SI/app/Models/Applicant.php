<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Applicant extends Model
{
    use Hasfactory;

    protected $fillable = [
        'user_id',
        'national_id',
        'first_name',
        'last_name',
        'dob',
        'gender',
        'place_of_birth',
        'nationality',
        'phone',
        'email',
        'residential_address',
        'postal_address',
    ];

    protected $casts = [
        'dob' => 'date', // Store and retrieve as date
    ];

    // Accessor to format `dob` as "d M Y" (e.g., "15 Mar 2000")
    public function dob(): Attribute
    {
        return Attribute::make(
            get: fn($value) => Carbon::parse($value)->format('d M Y'),
        );
    }

    /**
     * Applicant belongs to a User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTimestamps();
    }

    // Relationship with Program (Many-to-One)
    public function passportApplication(): HasMany
    {
        return $this->hasMany(PassportApplication::class);
    }

}
