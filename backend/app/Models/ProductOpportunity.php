<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductOpportunity extends Model
{
    protected $fillable = ['satker_id', 'product_id', 'existing_value', 'potensi_tambahan', 'target_akuisisi', 'realisasi', 'strategi'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
