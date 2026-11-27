<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperatingHour extends Model
{
    /**
     * Nama hari (1 = Senin ... 7 = Minggu).
     *
     * @var array<int, string>
     */
    public const DAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'day_from',
        'day_to',
        'open_time',
        'close_time',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'day_from' => 'integer',
            'day_to' => 'integer',
        ];
    }

    /**
     * Label rentang hari, contoh: "Senin – Jumat" atau "Sabtu".
     */
    public function dayRangeLabel(): string
    {
        $from = self::DAYS[$this->day_from] ?? (string) $this->day_from;
        $to = self::DAYS[$this->day_to] ?? (string) $this->day_to;

        return $this->day_from === $this->day_to ? $from : $from.' – '.$to;
    }

    /**
     * Jam buka dalam format H:i.
     */
    public function openTimeLabel(): string
    {
        return substr((string) $this->open_time, 0, 5);
    }

    /**
     * Jam tutup dalam format H:i.
     */
    public function closeTimeLabel(): string
    {
        return substr((string) $this->close_time, 0, 5);
    }
}
