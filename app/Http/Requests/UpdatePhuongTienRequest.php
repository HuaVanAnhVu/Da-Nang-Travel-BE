<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhuongTienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ma_phuong_tien'  => 'required|string|max:50',
            'ten_phuong_tien' => 'sometimes|required|string|max:150',
            'loai_xe'         => 'nullable|string|max:50',
            'so_cho_ngoi'     => 'sometimes|required|numeric|min:1|max:100',
            'tai_xe_ten'      => 'nullable|string|max:100',
            'tai_xe_sdt'      => 'nullable|string|max:20',
            'trang_thai'      => 'nullable|string|in:hoat_dong,bao_tri,ngung_hoat_dong',
            'ghi_chu'         => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'numeric'  => ':attribute phải là số.',
            'min'      => ':attribute không được nhỏ hơn :min.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'in'       => ':attribute không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_phuong_tien'  => 'Biển số xe / Mã phương tiện',
            'ten_phuong_tien' => 'Tên phương tiện',
            'loai_xe'         => 'Loại xe',
            'so_cho_ngoi'     => 'Số chỗ ngồi',
            'tai_xe_ten'      => 'Tên tài xế',
            'tai_xe_sdt'      => 'Số điện thoại tài xế',
            'trang_thai'      => 'Trạng thái',
            'ghi_chu'         => 'Ghi chú',
        ];
    }
}
