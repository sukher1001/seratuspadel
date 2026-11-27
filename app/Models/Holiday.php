<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'start_date',
        'end_date',
        'name',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Label rentang tanggal, contoh: "1 November 2026 – 3 November 2026"
     * atau "1 November 2026" jika hanya satu hari.
     */
    public function dateRangeLabel(): string
    {
        $start = $this->start_date?->locale('id')->translatedFormat('j F Y');

        if (! $this->end_date || $this->end_date->equalTo($this->start_date)) {
            return (string) $start;
        }

        $end = $this->end_date->locale('id')->translatedFormat('j F Y');

        return $start.' – '.$end;
    }
}
