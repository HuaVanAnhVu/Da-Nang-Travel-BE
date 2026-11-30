<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class HoSoDoiTac extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'DT';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'ho_so_doi_tacs';

    protected $primaryKey = 'ma_doi_tac';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dai_dien',
        'ten_cong_ty',
        'ma_so_thue',
        'giay_phep_kinh_doanh_url',
        'so_giay_phep',
        'pham_vi_hoat_dong',
        'chuc_vu',
        'dia_chi',
        'vi_do',
        'kinh_do',
        'email_lien_he',
        'website',
        'so_dien_thoai',
        'dien_thoai_ban',
        'hotline_dieu_hanh',
        'ngan_hang_ten',
        'ngan_hang_so_tk',
        'ngan_hang_chu_tk',
        'ngan_hang_chi_nhanh',
        'gio_mo_cua',
        'gioi_thieu',
        'trang_thai_duyet',
        'trang_thai',
        'ngay_duyet',
        'ly_do_tu_choi',
        'nguoi_duyet_id',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_doi_tac'] ?? null;
    }

    public function nguoiDaiDien()
    {
        return $this->belongsTo(NguoiDung::class, 'ma_nguoi_dai_dien', 'ma_nguoi_dung');
    }

    public function nhanViens()
    {
        return $this->hasMany(NhanVienDoiTac::class, 'ma_doi_tac', 'ma_doi_tac');
    }
}
