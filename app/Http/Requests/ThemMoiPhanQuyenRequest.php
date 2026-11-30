<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiPhanQuyenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_chuc_vu')) {
            $chucVu = $this->id_chuc_vu ?? $this->id_quyen;
            if ($chucVu !== null) {
                $this->merge(['ma_chuc_vu' => $chucVu]);
            }
        }
        if (!$this->filled('ma_nguoi_dung') && $this->filled('id_nguoi_dung')) {
            $this->merge(['ma_nguoi_dung' => $this->id_nguoi_dung]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_chuc_vu'       => 'required|string|exists:chuc_vus,ma_chuc_vu',
            'list_chuc_nang'   => 'required_without_all:ma_chuc_nang,id_chuc_nang|array|min:1',
            'list_chuc_nang.*' => 'string|exists:chuc_nangs,ma_chuc_nang',
            'ma_chuc_nang'     => 'nullable|string|exists:chuc_nangs,ma_chuc_nang',
            'id_chuc_nang'     => 'nullable|string|exists:chuc_nangs,ma_chuc_nang',
            'ma_nguoi_dung'    => 'nullable|string|exists:nguoi_dungs,ma_nguoi_dung',
        ];
    }

    public function messages(): array
    {
        return [
            'required'             => ':attribute không được để trống.',
            'required_without_all' => 'Vui lòng chọn ít nhất một chức năng để phân quyền.',
            'integer'              => ':attribute phải là số nguyên.',
            'array'                => ':attribute phải là danh sách hợp lệ.',
            'min'                  => ':attribute phải có ít nhất :min mục.',
            'exists'               => ':attribute không tồn tại trong hệ thống.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_chuc_vu'       => 'Chức vụ',
            'list_chuc_nang'   => 'Danh sách chức năng',
            'list_chuc_nang.*' => 'Chức năng',
            'ma_chuc_nang'     => 'Chức năng',
            'id_chuc_nang'     => 'Chức năng',
            'ma_nguoi_dung'    => 'Người dùng',
        ];
    }
}

