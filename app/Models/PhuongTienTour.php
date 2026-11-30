<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PhuongTienTour extends Model
{
    use HasFactory;

    protected $table = 'phuong_tien_tours';

    protected $primaryKey = 'ma_phuong_tien';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'ma_phuong_tien',
        'ten_phuong_tien',
        'loai_xe',
        'so_cho_ngoi',
        'tai_xe_ten',
        'tai_xe_sdt',
        'ma_doi_tac',
        'trang_thai',
        'ghi_chu',
    ];

    public function lichKhoiHanhs()
    {
        return $this->hasMany(LichKhoiHanh::class, 'ma_phuong_tien', 'ma_phuong_tien');
    }

    public function doiTac()
    {
        return $this->belongsTo(HoSoDoiTac::class, 'ma_doi_tac', 'ma_doi_tac');
    }
}
