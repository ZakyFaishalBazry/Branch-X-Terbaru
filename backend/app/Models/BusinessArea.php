<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BusinessArea extends Model
{
    protected $fillable = [
        'pic_mandiri_id', 'nama_usaha', 'kategori', 'area', 'potensi_produk',
        'prioritas', 'status', 'latitude', 'longitude', 'catatan',
    ];

    public function picMandiri(): BelongsTo { return $this->belongsTo(User::class, 'pic_mandiri_id'); }
}
