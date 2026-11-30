<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class HoaDon extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'HD';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'hoa_dons';

    protected $primaryKey = 'ma_hoa_don';

    public $timestamps = true;

    protected $fillable = [
        'ma_dat_tour',
        'tong_tien',
        'trang_thai',
        'ngay_thanh_toan',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_hoa_don'] ?? null;
    }
}
