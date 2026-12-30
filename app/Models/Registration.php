<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    // Status dan jadwal sengaja tidak bisa diisi langsung dari form peserta.
    protected $fillable = [
        'name', 'institution', 'major', 'student_number',
        'phone', 'type', 'start_date', 'end_date',
    ];

    protected $attributes = ['status' => 'draf'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'submitted_at' => 'datetime',
            'interview_at' => 'datetime',
        ];
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    /** Tahap yang sedang berjalan: 2 diperiksa, 3 wawancara, 4 hasil, 5 selesai. */
    public function step(): int
    {
        return match ($this->status) {
            'wawancara' => 3,
            'diterima', 'ditolak' => 5,
            default => 2,
        };
    }
}
