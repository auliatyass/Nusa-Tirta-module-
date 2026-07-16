<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TagihanAir extends Model
{
    protected $table = 'tagihan_air';
    protected $primaryKey = 'id_tagihan';
    public $timestamps = false;
    protected $fillable = [
        'tenant_id',
        'id_pencatatan',
        'total_tagihan',
        'STATUS',
        'id_warga',
        'bulan',
        'tahun',
        'tanggal_tagihan',
    ];
    public function pencatatan()
    {
        return $this->belongsTo(PencatatanMeter::class, 'id_pencatatan', 'id_pencatatan');
    }
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'id_warga', 'id');
    }
}