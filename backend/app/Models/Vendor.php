<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    protected $fillable = [
        'institution_id', 'satker_id', 'pic_mandiri_id', 'nama_vendor',
        'level_vendor', 'jenis_belanja', 'existing_bank', 'potensi_bisnis',
        'estimasi_dpk_miliar', 'potensi_payroll', 'produk_existing',
        'pic_vendor_nama', 'pic_vendor_kontak', 'kendala', 'next_action', 'status_akuisisi',
    ];

    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
    public function satker(): BelongsTo { return $this->belongsTo(Satker::class); }
    public function picMandiri(): BelongsTo { return $this->belongsTo(User::class, 'pic_mandiri_id'); }
}
