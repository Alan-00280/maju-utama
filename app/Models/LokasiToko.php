<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiToko extends Model
{
    protected $table = 'lokasi_toko';
    protected $primaryKey = 'barcode';
    protected $guarded = ['barcode'];
    public $timestamps = false;
    public $incrementing = false;
    protected $keyType = 'string';
}
