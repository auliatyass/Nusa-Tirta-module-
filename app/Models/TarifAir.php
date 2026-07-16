<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifAir extends Model
{
    protected $table = 'tarif_air';
    protected $primaryKey = 'id_tarif';
    public $timestamps = false; // ✅ tambahkan ini

    protected $fillable = [
        'tenant_id',
        'nama_tarif',
        'harga_per_m3',
        'biaya_admin',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}