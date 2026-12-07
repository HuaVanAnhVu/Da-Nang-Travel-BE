<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DanhGia extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'DG';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'danh_gias';

    protected $primaryKey = 'ma_danh_gia';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dung',
        'ma_dia_diem',
        'ma_tour',
        'so_sao',
        'noi_dung',
        'trang_thai',
        'nguoi_kiem_duyet_id',
        'ngay_kiem_duyet',
        'ly_do_an',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_danh_gia'] ?? null;
    }

    public function tour()
    {
        return $this->belongsTo(TourDuLich::class, 'ma_tour', 'ma_tour');
    }

    public function diaDiem()
    {
        return $this->belongsTo(DiaDiem::class, 'ma_dia_diem', 'ma_dia_diem');
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'ma_nguoi_dung', 'ma_nguoi_dung');
    }
}
