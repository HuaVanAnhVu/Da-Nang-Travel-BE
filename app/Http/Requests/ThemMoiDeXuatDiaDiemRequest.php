<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiDeXuatDiaDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ten_dia_diem') && $this->filled('name')) {
            $this->merge(['ten_dia_diem' => $this->name]);
        }
    }

    public function rules(): array
    {
        return [
            'ten_dia_diem'         => 'required|string|max:255',
            'ma_danh_muc'          => 'nullable|string|exists:danh_muc_dia_diems,ma_danh_muc',
            'ma_huyen_cu'          => 'nullable|string|max:10',
            'ma_xa'                => 'nullable|string|max:10',
            'dia_chi'              => 'nullable|string|max:255',
            'vi_do'                => 'nullable|numeric',
            'kinh_do'              => 'nullable|numeric',
            'hinh_anh'             => 'nullable|string',
            'mo_ta'                => 'nullable|string',
            'gio_mo_cua'           => 'nullable|string',
            'gio_dong_cua'         => 'nullable|string',
            'gia_tham_khao'        => 'nullable|numeric|min:0',
            'link_dat_phong'       => 'nullable|string|max:1000',
            'thoi_luong_tham_quan' => 'nullable|integer|min:0',
            'tags'                 => 'nullable|array',
            'tags.*'               => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'numeric'  => ':attribute phải là số.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'min'      => ':attribute không được nhỏ hơn :min.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_dia_diem'         => 'Tên địa điểm',
            'ma_danh_muc'          => 'Danh mục địa điểm',
            'dia_chi'              => 'Địa chỉ',
            'vi_do'                => 'Vĩ độ',
            'kinh_do'              => 'Kinh độ',
            'hinh_anh'             => 'Hình ảnh',
            'mo_ta'                => 'Mô tả',
            'gio_mo_cua'           => 'Giờ mở cửa',
            'gio_dong_cua'         => 'Giờ đóng cửa',
            'gia_tham_khao'        => 'Giá tham khảo',
            'thoi_luong_tham_quan' => 'Thời lượng tham quan',
        ];
    }
}
