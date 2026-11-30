<?php

namespace App\Models;

use App\Traits\HasAutoStringCode;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TheSoThich extends Model
{
    use HasFactory;
    use HasAutoStringCode;

    public const CODE_PREFIX = 'THE';

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'the_so_thichs';

    protected $primaryKey = 'ma_the';

    public $timestamps = true;


    protected $fillable = [
        'ten_the',
        'nhom_the',
        'mo_ta',
    ];

}
