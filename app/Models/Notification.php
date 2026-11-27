<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'source',
        'title',
        'message',
        'url',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    public function scopeRead(Builder $query): Builder
    {
        return $query->where('is_read', true);
    }

    public function markAsRead(): bool
    {
        return $this->update(['is_read' => true]);
    }

    public function markAsUnread(): bool
    {
        return $this->update(['is_read' => false]);
    }

    /**
     * Buat notifikasi dari booking yang baru dibuat (dashboard / guest).
     */
    public static function bookingCreated(Booking $booking, string $source): self
    {
        $booking->loadMissing(['customer', 'courtType', 'transaction']);

        $tanggal = Carbon::parse($booking->date)->locale('id');
        $jam = substr($booking->start_time, 0, 5).' – '.substr($booking->end_time, 0, 5);
        $invoice = $booking->invoice_code ?: $booking->transaction?->invoice_code;

        return static::create([
            'user_id' => null,
            'type' => 'booking_created',
            'source' => $source,
            'title' => $source === 'dashboard'
                ? 'Booking baru dari dashboard'
                : 'Booking baru dari pengunjung',
            'message' => ($booking->customer?->name ?? 'Pengunjung')
                .' | '.$tanggal->translatedFormat('d M Y')
                .' '.$jam
                .' | '.($booking->courtType?->name ?? '-'),
            'url' => $invoice
                ? route('guest.invoice', $invoice)
                : route('dashboard', ['bulan' => $tanggal->format('Y-m')]),
            'is_read' => false,
        ]);
    }
}
