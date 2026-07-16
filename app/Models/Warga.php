<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Warga extends Model
{
    use SoftDeletes;
    protected $table = 'warga';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'tenant_id',
        'nik_enkripsi',
        'no_kk_enkripsi',
        'nama_lengkap',
	'alamat', 
        'tempat_lahir',
        'tgl_lahir',
        'jenis_kelamin',
        'agama',
        'status_nikah',
        'pekerjaan',
        'telepon',
        'email',
        'aktif',
    ];
    protected $dates = ['deleted_at'];
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}