<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['code', 'name', 'unit_type', 'is_credit_product', 'is_active'];
    protected $casts = ['is_credit_product' => 'boolean', 'is_active' => 'boolean'];
}
