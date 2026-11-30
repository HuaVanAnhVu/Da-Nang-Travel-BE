<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NguoiDung extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'ND';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    public const IS_CHUA_KICH_HOAT = 0;
    public const IS_DA_KICH_HOAT   = 1;

    protected $table = 'nguoi_dungs';

    protected $primaryKey = 'ma_nguoi_dung';

    public $timestamps = true;

    protected $fillable = [
        'ho_va_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'ngay_sinh',
        'dia_chi',
        'anh_dai_dien',
        'trang_thai',
        'is_kich_hoat',
        'ma_xac_thuc',
    ];

    protected $hidden = [
        'mat_khau',
    ];

    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    /**
     * Alias id <-> ma_nguoi_dung
     */
    public function getIdAttribute()
    {
        return $this->attributes['ma_nguoi_dung'] ?? null;
    }

    /**
     * Alias is_xac_thuc <-> is_kich_hoat
     */
    public function getIsXacThucAttribute()
    {
        return $this->attributes['is_kich_hoat'] ?? 1;
    }

    public function setIsXacThucAttribute($value)
    {
        $this->attributes['is_kich_hoat'] = $value;
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'ma_nguoi_dung', 'ma_nguoi_dung');
    }

    public function hoSoDoiTac()
    {
        return $this->hasOne(HoSoDoiTac::class, 'ma_nguoi_dai_dien', 'ma_nguoi_dung');
    }

    public function nhanVienDoiTac()
    {
        return $this->hasOne(NhanVienDoiTac::class, 'ma_nguoi_dung', 'ma_nguoi_dung');
    }
}
