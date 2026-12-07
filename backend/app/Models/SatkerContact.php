<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SatkerContact extends Model
{
    protected $fillable = ['satker_id', 'nama', 'jabatan', 'bagian_unit', 'nomor_kontak', 'email', 'status_hubungan'];
}
