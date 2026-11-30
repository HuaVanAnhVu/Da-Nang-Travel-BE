<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class XaPhuong extends Model
{
    use HasFactory;

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'xa_phuongs';

    protected $primaryKey = 'ma_xa';
    protected $keyType = 'string';
    public $incrementing = false;

    public $timestamps = true;


    protected $fillable = [
        'ma_xa',
        'ma_tinh',
        'ma_huyen',
        'ten_xa',
        'loai_don_vi',
        'dang_hoat_dong',
    ];

    public function quanHuyen()
    {
        return $this->belongsTo(QuanHuyen::class, 'ma_huyen', 'ma_huyen');
    }

    public function diaDiems()
    {
        return $this->hasMany(DiaDiem::class, 'ma_xa', 'ma_xa');
    }
}
