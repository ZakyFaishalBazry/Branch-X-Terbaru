<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    protected $fillable = ['code', 'name', 'strategy_focus', 'strategy_description'];

    public function satkers(): HasMany
    {
        return $this->hasMany(Satker::class);
    }
}
