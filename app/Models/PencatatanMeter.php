<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PencatatanMeter extends Model
{
    protected $table = 'pencatatan_meter';
    protected $primaryKey = 'id_pencatatan';
    public $timestamps = false;
    protected $fillable = [
        'tenant_id',
        'id_meteran',
        'bulan',
        'tahun',
        'meter_awal',
        'meter_akhir',
        'pemakaian',
    ];
    public function meteran()
    {
        return $this->belongsTo(Meteran::class, 'id_meteran', 'id_meteran');
    }
    public function tagihan()
    {
        return $this->hasOne(TagihanAir::class, 'id_pencatatan', 'id_pencatatan');
    }
}