<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DatTour extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'DD';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'dat_tours';

    protected $primaryKey = 'ma_dat_tour';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dung',
        'ma_lich_khoi_hanh',
        'ma_voucher',
        'ngay_ap_dung_voucher',
        'so_nguoi',
        'tong_tien',
        'so_tien_giam',
        'thanh_tien',
        'trang_thai',
        'ghi_chu',
        'ly_do_tu_choi',
        'ly_do_huy',
        'ngay_huy',
        'het_han_giu_cho',
        'phien_ban_chinh_sach',
        'ti_le_hoan_chot',
        'so_tien_hoan_lai',
        'nguoi_xu_ly_id',
        'ngay_xu_ly',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_dat_tour'] ?? null;
    }

    public function lichKhoiHanh()
    {
        return $this->belongsTo(LichKhoiHanh::class, 'ma_lich_khoi_hanh', 'ma_lich_khoi_hanh');
    }

    public function tour()
    {
        return $this->hasOneThrough(
            TourDuLich::class,
            LichKhoiHanh::class,
            'ma_lich_khoi_hanh',
            'ma_tour',
            'ma_lich_khoi_hanh',
            'ma_tour'
        );
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'ma_nguoi_dung', 'ma_nguoi_dung');
    }

    public function hoaDon()
    {
        return $this->hasOne(HoaDon::class, 'ma_dat_tour', 'ma_dat_tour');
    }

    public function khachThamGias()
    {
        return $this->hasMany(KhachThamGiaTour::class, 'ma_dat_tour', 'ma_dat_tour');
    }
}
