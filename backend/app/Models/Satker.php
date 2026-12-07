<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Satker extends Model
{
    protected $fillable = [
        'institution_id', 'pic_mandiri_id', 'kode_satker', 'nama_satker',
        'jenis_satker', 'jumlah_personel', 'existing_payroll', 'giv_available',
        'prioritas', 'status_akuisisi', 'estimasi_dpk_miliar', 'next_action', 'target_closing',
    ];

    protected $casts = [
        'giv_available' => 'boolean',
        'estimasi_dpk_miliar' => 'decimal:2',
        'target_closing' => 'date',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function picMandiri(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_mandiri_id');
    }

    public function contact(): HasOne
    {
        return $this->hasOne(SatkerContact::class);
    }

    public function productOpportunities(): HasMany
    {
        return $this->hasMany(ProductOpportunity::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function vendors(): HasMany
    {
        return $this->hasMany(Vendor::class);
    }

    public function getGapPayrollAttribute(): ?int
    {
        if (!$this->giv_available || $this->existing_payroll === null) {
            return null;
        }
        return max(0, $this->jumlah_personel - $this->existing_payroll);
    }

    public function getPenetrasiPayrollAttribute(): ?float
    {
        if (!$this->giv_available || $this->existing_payroll === null || $this->jumlah_personel <= 0) {
            return null;
        }
        return round(($this->existing_payroll / $this->jumlah_personel) * 100, 1);
    }
}
