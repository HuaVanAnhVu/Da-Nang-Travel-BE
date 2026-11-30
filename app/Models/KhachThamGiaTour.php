<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class KhachThamGiaTour extends Model
{
    use HasFactory, SoftDeletes;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'KT';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'khach_tham_gia_tours';

    protected $primaryKey = 'ma_khach';

    public $timestamps = true;


    protected $fillable = [
        'ma_dat_tour',
        'ho_ten',
        'so_dien_thoai',
        'loai_khach',
        'ghi_chu',
    ];

}
