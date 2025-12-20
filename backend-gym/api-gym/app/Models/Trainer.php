<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'specialization',
        'experience_years',
        'rating',
        'salary',
    ];

    /**
     * Get the payments for the trainer.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the members for the trainer.
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'trainer_member');
    }
}
