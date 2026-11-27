<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourtType extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price_per_hour',
    ];

    /**
     * Bookings for this court type.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
