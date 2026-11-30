<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Voucher extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'VC';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'vouchers';

    protected $primaryKey = 'ma_voucher';

    public $timestamps = true;

    protected $fillable = [
        'nguoi_tao_id',
        'ma_doi_tac',
        'ma_giam_gia',
        'loai_giam_gia',
        'gia_tri_giam',
        'gia_tri_don_toi_thieu',
        'giam_toi_da',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'gioi_han_su_dung',
        'so_lan_da_dung',
        'trang_thai_kich_hoat',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_voucher'] ?? null;
    }

    public function doiTac()
    {
        return $this->belongsTo(HoSoDoiTac::class, 'ma_doi_tac', 'ma_doi_tac');
    }
}
