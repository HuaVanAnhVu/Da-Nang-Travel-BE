<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class TourDuLich extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'TOUR';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'tour_du_lichs';

    protected $primaryKey = 'ma_tour';

    public $timestamps = true;

    protected $fillable = [
        'ma_doi_tac',
        'ten_tour',
        'hinh_anh',
        'mo_ta',
        'so_ngay',
        'gia_nguoi_lon',
        'gia_tre_em',
        'gia_em_be',
        'diem_tap_trung',
        'vi_tri_cu_the',
        'diem_don_phu',
        'noi_dung_bao_gom',
        'noi_dung_khong_bao_gom',
        'trang_thai_duyet',
        'trang_thai',
        'nguoi_duyet_id',
        'ly_do_tu_choi',
    ];

    protected $casts = [
        'diem_don_phu' => 'array',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_tour'] ?? null;
    }

    public function doiTac()
    {
        return $this->belongsTo(HoSoDoiTac::class, 'ma_doi_tac', 'ma_doi_tac');
    }

    public function lichKhoiHanhs()
    {
        return $this->hasMany(LichKhoiHanh::class, 'ma_tour', 'ma_tour');
    }

    public function tuyenDiems()
    {
        return $this->hasMany(TuyenDiemTour::class, 'ma_tour', 'ma_tour');
    }
}
