<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHuongDanVienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ma_nhan_vien'          => 'nullable|string|max:50',
            'id'                    => 'nullable|string|max:50',
            'ho_ten'                => 'sometimes|required|string|max:255',
            'so_dien_thoai'         => 'sometimes|required|string|max:20',
            'email'                 => 'nullable|email|max:255',
            'so_the_huong_dan_vien' => 'nullable|string|max:50',
            'loai_the'              => 'nullable|string|in:noi_dia,quoc_te,tai_diem',
            'ngon_ngu'              => 'nullable|string|max:255',
            'kinh_nghiem_nam'       => 'nullable|integer|min:0|max:60',
            'chuyen_tuyen'          => 'nullable|string|max:255',
            'avatar'                => 'nullable|string|max:255',
            'trang_thai'            => 'nullable|integer|in:0,1',
            'ghi_chu'               => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'email'    => ':attribute không đúng định dạng email.',
            'integer'  => ':attribute phải là số nguyên.',
            'min'      => ':attribute không được nhỏ hơn :min.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'in'       => ':attribute không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_nhan_vien'          => 'Mã hướng dẫn viên',
            'id'                    => 'Mã hướng dẫn viên',
            'ho_ten'                => 'Họ và tên hướng dẫn viên',
            'so_dien_thoai'         => 'Số điện thoại',
            'email'                 => 'Email',
            'so_the_huong_dan_vien' => 'Số thẻ hướng dẫn viên',
            'loai_the'              => 'Loại thẻ',
            'ngon_ngu'              => 'Ngôn ngữ',
            'kinh_nghiem_nam'       => 'Số năm kinh nghiệm',
            'chuyen_tuyen'          => 'Chuyên tuyến',
            'avatar'                => 'Ảnh thẻ',
            'trang_thai'            => 'Trạng thái',
            'ghi_chu'               => 'Ghi chú',
        ];
    }
}
