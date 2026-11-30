<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDanhMucDiaDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_danh_muc') && $this->filled('id')) {
            $this->merge(['ma_danh_muc' => $this->id]);
        }
    }

    public function rules(): array
    {
        $id = $this->ma_danh_muc ?? $this->id;

        return [
            'ma_danh_muc'  => 'required|string|exists:danh_muc_dia_diems,ma_danh_muc',
            'ten_danh_muc' => 'required|string|max:100|unique:danh_muc_dia_diems,ten_danh_muc,' . $id . ',ma_danh_muc',
            'bieu_tuong'   => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'integer'  => ':attribute phải là số nguyên.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'unique'   => ':attribute đã tồn tại trong hệ thống.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_danh_muc'  => 'Mã danh mục địa điểm',
            'ten_danh_muc' => 'Tên danh mục địa điểm',
            'bieu_tuong'   => 'Biểu tượng danh mục',
        ];
    }
}

