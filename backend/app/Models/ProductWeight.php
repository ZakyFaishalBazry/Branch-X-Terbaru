<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductWeight extends Model
{
    protected $fillable = [
        'product_id',
        'weight_percent',
        'requires_internal_validation',
        'notes',
    ];

    protected $casts = [
        'weight_percent' => 'decimal:2',
        'requires_internal_validation' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
