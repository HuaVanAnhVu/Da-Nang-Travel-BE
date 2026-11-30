<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DanhMucDiaDiem extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'DM';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'danh_muc_dia_diems';

    protected $primaryKey = 'ma_danh_muc';

    public $timestamps = true;

    protected $fillable = [
        'ten_danh_muc',
        'bieu_tuong',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_danh_muc'] ?? null;
    }

    public function diaDiems()
    {
        return $this->hasMany(DiaDiem::class, 'ma_danh_muc', 'ma_danh_muc');
    }
}
