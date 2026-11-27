<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalFacility extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'item',
        'price',
        'qty',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'integer',
        'qty' => 'integer',
    ];
}
