<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChucNang extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'CN';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'chuc_nangs';

    protected $primaryKey = 'ma_chuc_nang';

    public $timestamps = true;

    protected $fillable = [
        'ten_chuc_nang',
        'ma_nhom_chuc_nang',
        'mo_ta',
        'duong_dan',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_chuc_nang'] ?? null;
    }
}
