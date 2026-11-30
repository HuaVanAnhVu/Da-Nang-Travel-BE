<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThongBao extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'TB';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'thong_baos';

    protected $primaryKey = 'ma_thong_bao';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_nhan',
        'tieu_de',
        'noi_dung',
        'loai_thong_bao',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_thong_bao'] ?? null;
    }
}
