<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meteran extends Model
{
    protected $table = 'meteran';
    protected $primaryKey = 'id_meteran';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'tenant_id',
        'id_pelanggan',
        'nomor_meter',
        'lokasi',
        'barcode',
        'id_tarif',
        'angka_meter',
        'periode',
        'status_pembayaran',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(PelangganAir::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function tarif()
    {
        return $this->belongsTo(TarifAir::class, 'id_tarif', 'id_tarif');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}