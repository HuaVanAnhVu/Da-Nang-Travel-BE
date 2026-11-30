<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PhienDangNhap extends Model
{
    use HasFactory;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'PDN';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'phien_dang_nhaps';

    protected $primaryKey = 'ma_phien';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dung',
        'refresh_token_hash',
        'thiet_bi',
        'ip_address',
        'het_han_luc',
        'ngay_thu_hoi',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_phien'] ?? null;
    }
}
