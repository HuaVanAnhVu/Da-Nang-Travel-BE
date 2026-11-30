<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLichKhoiHanhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_lich_khoi_hanh') && $this->filled('id')) {
            $this->merge(['ma_lich_khoi_hanh' => $this->id]);
        }

        if ($this->has('trang_thai')) {
            $st = $this->trang_thai;
            if ($st === 1 || $st === '1' || $st === 'mo_ban') {
                $this->merge(['trang_thai' => 'mo_ban']);
            } elseif ($st === 0 || $st === '0' || $st === 'da_dong') {
                $this->merge(['trang_thai' => 'da_dong']);
            } elseif ($st === 'da_huy') {
                $this->merge(['trang_thai' => 'da_huy']);
            }
        }
    }

    public function rules(): array
    {
        return [
            'ma_lich_khoi_hanh'     => 'required|string|exists:lich_khoi_hanhs,ma_lich_khoi_hanh',
            'ma_tour'               => 'nullable|string|exists:tour_du_lichs,ma_tour',
            'ngay_khoi_hanh'        => 'nullable|date',
            'ngay_ket_thuc_du_kien' => 'nullable|date',
            'gio_khoi_hanh'         => 'nullable|string',
            'tong_so_cho'           => 'nullable|integer|min:1',
            'so_cho_con_lai'        => 'nullable|integer|min:0',
            'trang_thai'            => 'nullable|string|in:mo_ban,da_dong,da_huy',
            'ma_phuong_tien'        => 'nullable|string|max:50',
            'ma_huong_dan_vien'     => 'nullable|string|exists:nhan_vien_doi_tacs,ma_nhan_vien',
            'ten_huong_dan_vien'    => 'nullable|string|max:150',
            'sdt_huong_dan_vien'    => 'nullable|string|max:20',
            'kinh_nghiem_hdv'       => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'date'     => ':attribute phải là định dạng ngày hợp lệ.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
            'min'      => ':attribute không được nhỏ hơn :min.',
            'in'       => ':attribute không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_lich_khoi_hanh'     => 'Mã lịch khởi hành',
            'ma_tour'               => 'Mã tour du lịch',
            'ngay_khoi_hanh'        => 'Ngày khởi hành',
            'ngay_ket_thuc_du_kien' => 'Ngày kết thúc dự kiến',
            'gio_khoi_hanh'         => 'Giờ khởi hành',
            'tong_so_cho'           => 'Tổng số chỗ',
            'so_cho_con_lai'        => 'Số chỗ còn lại',
            'trang_thai'            => 'Trạng thái lịch khởi hành',
        ];
    }
}
