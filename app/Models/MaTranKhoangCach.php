<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaTranKhoangCach extends Model
{
    use HasFactory;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'KC';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'ma_tran_khoang_cachs';

    protected $primaryKey = 'ma_khoang_cach';

    public $timestamps = true;

    protected $fillable = [
        'dia_diem_xuat_phat_id',
        'dia_diem_dich_den_id',
        'khoang_cach_met',
        'thoi_gian_giay',
        'loai_phuong_tien',
        'nguon_du_lieu',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_khoang_cach'] ?? null;
    }
}
