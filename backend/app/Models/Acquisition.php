<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acquisition extends Model
{
    protected $fillable = [
        'pic_mandiri_id', 'institution_id', 'target_akuisisi', 'ekosistem',
        'produk', 'target_nilai', 'realisasi_nilai', 'stage', 'prioritas',
        'kendala', 'next_action', 'due_date', 'status',
    ];

    protected $casts = ['due_date' => 'date'];

    public function picMandiri(): BelongsTo { return $this->belongsTo(User::class, 'pic_mandiri_id'); }
}
