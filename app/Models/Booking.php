<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'court_type_id',
        'customer_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'invoice_code',
        'transaction_id',
        'created_by',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    /**
     * The court type this booking belongs to (nullable).
     */
    public function courtType(): BelongsTo
    {
        return $this->belongsTo(CourtType::class);
    }

    /**
     * The customer for this booking (nullable).
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * The user who created the booking (nullable).
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * The transaction this booking belongs to (nullable).
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }
}
