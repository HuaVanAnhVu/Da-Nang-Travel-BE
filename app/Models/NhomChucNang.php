<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NhomChucNang extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'NCN';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'nhom_chuc_nangs';

    protected $primaryKey = 'ma_nhom_chuc_nang';

    public $timestamps = true;

    protected $fillable = [
        'ten_nhom_chuc_nang',
        'mo_ta',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_nhom_chuc_nang'] ?? null;
    }
}

