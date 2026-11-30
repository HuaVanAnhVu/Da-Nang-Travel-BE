<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TinhThanh extends Model
{
    use HasFactory;

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'tinh_thanhs';

    protected $primaryKey = 'ma_tinh';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'ma_tinh',
        'ten_tinh',
        'loai_don_vi',
        'trang_thai',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_tinh'] ?? null;
    }
}
