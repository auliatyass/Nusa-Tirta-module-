<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Filament\Models\Contracts\HasCurrentTenantLabel;

class Tenant extends Model implements HasCurrentTenantLabel
{
    use SoftDeletes;

    protected $table = 'tenants';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
    'id',
    'NAME',
    'CODE',
    'subdomain',
    'province',
    'regency',
    'district',
    'village_code',
    'village_head_name',
    'sk_number',
    'email',
    'phone',
    'address',
    'logo',
    'STATUS',
    'subscription_tier',
    'subscription_start',
    'subscription_end',
];

    public function getCurrentTenantLabel(): string
    {
        return $this->NAME ?? '';
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            if (empty($model->subdomain)) {
                $model->subdomain = Str::slug($model->NAME);
            }
            if (empty($model->STATUS)) {
                $model->STATUS = 'active';
            }
        });
    }
}