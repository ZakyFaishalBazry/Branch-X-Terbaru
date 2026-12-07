<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTarget extends Model
{
    protected $fillable = ['product_id', 'periode', 'target_value', 'actual_value'];

    protected $casts = [
        'target_value' => 'decimal:2',
        'actual_value' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
