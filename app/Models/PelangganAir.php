<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PelangganAir extends Model
{
    protected $table = 'pelanggan_air';
    protected $primaryKey = 'id_pelanggan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'id_warga',
        'nomor_pelanggan',
        'STATUS',
    ];

    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga', 'id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}