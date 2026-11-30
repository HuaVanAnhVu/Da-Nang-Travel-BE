<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class LichTrinh extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'LT';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'lich_trinhs';

    protected $primaryKey = 'ma_lich_trinh';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dung',
        'ten_lich_trinh',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'tong_ngan_sach',
        'so_nguoi',
        'phuong_tien',
        'nhip_do',
        'tong_chi_phi_du_kien',
        'ti_le_phu_hop',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_lich_trinh'] ?? null;
    }
}
