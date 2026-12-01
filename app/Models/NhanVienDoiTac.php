<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhanVienDoiTac extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'NV';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'nhan_vien_doi_tacs';

    protected $primaryKey = 'ma_nhan_vien';

    public $timestamps = true;

    protected $fillable = [
        'ma_doi_tac',
        'ma_nguoi_dung',
        'ho_ten',
        'so_dien_thoai',
        'email',
        'ngay_sinh',
        'gioi_tinh',
        'so_the_huong_dan_vien',
        'loai_the',
        'ngon_ngu',
        'kinh_nghiem_nam',
        'chuyen_tuyen',
        'anh_the',
        'trang_thai',
        'ghi_chu',
    ];

}
