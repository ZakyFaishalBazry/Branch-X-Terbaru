<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'acquisition_id', 'satker_id', 'pic_mandiri_id', 'tanggal', 'jenis_aktivitas',
        'target_nama', 'hasil_pertemuan', 'kendala', 'next_action', 'due_date', 'status',
    ];

    protected $casts = ['tanggal' => 'date', 'due_date' => 'date'];

    public function picMandiri(): BelongsTo { return $this->belongsTo(User::class, 'pic_mandiri_id'); }
    public function satker(): BelongsTo { return $this->belongsTo(Satker::class); }
}
