<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class Admin extends Authenticatable
{
    use Notifiable, SoftDeletes, HasApiTokens, HasFactory;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'AD';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'admins';
    protected $primaryKey = 'ma_admin';

    protected $fillable = [
        'ma_nguoi_dung',
        'ho_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'ma_chuc_vu',
        'tinh_trang',
    ];

    protected $hidden = [
        'mat_khau',
        'remember_token',
    ];

    protected $casts = [
        'tinh_trang' => 'integer',
    ];

    /**
     * Định nghĩa cột mật khẩu cho Auth driver
     */
    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'ma_nguoi_dung', 'ma_nguoi_dung');
    }

    public function chucVu()
    {
        return $this->belongsTo(ChucVu::class, 'ma_chuc_vu', 'ma_chuc_vu');
    }
}
