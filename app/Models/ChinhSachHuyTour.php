<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChinhSachHuyTour extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'CS';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'chinh_sach_huy_tours';

    protected $primaryKey = 'ma_chinh_sach';

    public $timestamps = true;

    protected $fillable = [
        'ma_tour',
        'phien_ban',
        'so_gio_truoc_khoi_hanh',
        'ti_le_hoan_tien',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_chinh_sach'] ?? null;
    }
}
