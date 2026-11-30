<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChucVu extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'CV';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'chuc_vus';

    protected $primaryKey = 'ma_chuc_vu';

    public $timestamps = true;

    protected $fillable = [
        'ten_chuc_vu',
        'mo_ta',
        'trang_thai',
    ];

    /**
     * Đồng bộ thuộc tính id và ma_chuc_vu
     */
    public function getIdAttribute()
    {
        return $this->attributes['ma_chuc_vu'] ?? null;
    }
}
