<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class BaoCaoViPham extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'BC';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'bao_cao_vi_phams';

    protected $primaryKey = 'ma_bao_cao';

    public $timestamps = true;

    protected $fillable = [
        'nguoi_bao_cao_id',
        'ma_dia_diem',
        'ma_tour',
        'ma_danh_gia',
        'loai_ly_do',
        'mo_ta',
        'trang_thai_xu_ly',
        'nguoi_xu_ly_id',
        'ket_qua_xu_ly',
        'ngay_xu_ly',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_bao_cao'] ?? null;
    }
}
