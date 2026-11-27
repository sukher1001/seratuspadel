<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'item_type',
        'item_id',
        'qty',
        'unit_price',
        'subtotal',
        'notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal'   => 'decimal:2',
    ];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    // Nama item diambil dari tabel master terkait (kolom item_name tidak disimpan di DB)
    public function getItemNameAttribute(): string
    {
        if ($this->item_type === 'court') {
            return CourtType::whereKey($this->item_id)->value('name') ?? 'Lapangan';
        }
        if ($this->item_type === 'rental') {
            return RentalFacility::whereKey($this->item_id)->value('item') ?? 'Fasilitas';
        }
        if ($this->item_type === 'menu') {
            return Menu::whereKey($this->item_id)->value('name') ?? 'Menu';
        }

        return '-';
    }
}
