<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class LichSuGiaoDich extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'GD';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'lich_su_giao_dichs';

    protected $primaryKey = 'ma_giao_dich';

    public $timestamps = true;

    protected $fillable = [
        'ma_hoa_don',
        'loai_giao_dich',
        'phuong_thuc',
        'so_tien',
        'nguoi_xac_nhan',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_giao_dich'] ?? null;
    }
}
