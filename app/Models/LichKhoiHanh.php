<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class LichKhoiHanh extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'LKH';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'lich_khoi_hanhs';

    protected $primaryKey = 'ma_lich_khoi_hanh';

    public $timestamps = true;


    protected $fillable = [
        'ma_tour',
        'ma_phuong_tien',
        'ma_huong_dan_vien',
        'ngay_khoi_hanh',
        'ngay_ket_thuc_du_kien',
        'gio_khoi_hanh',
        'tong_so_cho',
        'so_cho_con_lai',
        'trang_thai',
        'ten_huong_dan_vien',
        'sdt_huong_dan_vien',
        'kinh_nghiem_hdv',
    ];

    public function tour()
    {
        return $this->belongsTo(TourDuLich::class, 'ma_tour', 'ma_tour');
    }

    public function phuongTien()
    {
        return $this->belongsTo(PhuongTienTour::class, 'ma_phuong_tien', 'ma_phuong_tien');
    }

    public function huongDanVien()
    {
        return $this->belongsTo(NhanVienDoiTac::class, 'ma_huong_dan_vien', 'ma_nhan_vien');
    }

    public function datTours()
    {
        return $this->hasMany(DatTour::class, 'ma_lich_khoi_hanh', 'ma_lich_khoi_hanh');
    }
}
