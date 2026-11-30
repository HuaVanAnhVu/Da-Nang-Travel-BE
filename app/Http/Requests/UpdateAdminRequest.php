<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Đồng bộ ho_ten nếu gửi lên ho_va_ten
        if ($this->has('ho_va_ten') && !$this->has('ho_ten')) {
            $this->merge(['ho_ten' => $this->ho_va_ten]);
        }
        // Đồng bộ tinh_trang nếu gửi lên is_block
        if ($this->has('is_block') && !$this->has('tinh_trang')) {
            $this->merge(['tinh_trang' => $this->is_block == 1 ? 0 : 1]);
        }
        if ($this->mat_khau === '' || $this->mat_khau === null) {
            $this->request->remove('mat_khau');
        }
    }

    public function rules(): array
    {
        $id = $this->ma_admin ?? $this->id;

        return [
            'ma_admin'      => 'nullable|string|exists:admins,ma_admin',
            'id'            => 'nullable|string',
            'ho_ten'        => 'required|string|max:255',
            'email'         => 'required|email|unique:admins,email,' . $id . ',ma_admin',
            'mat_khau'      => 'nullable|string|min:6',
            'so_dien_thoai' => 'nullable|string|max:20',
            'ma_chuc_vu'    => 'nullable|string|exists:chuc_vus,ma_chuc_vu',
            'ma_nguoi_dung' => 'nullable|string|exists:nguoi_dungs,ma_nguoi_dung',
            'tinh_trang'    => 'nullable|integer|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'ma_admin.required' => 'Mã Admin không được để trống.',
            'ma_admin.exists'   => 'Mã Admin không tồn tại.',
            'required'          => ':attribute không được để trống.',
            'email'             => ':attribute không đúng định dạng email.',
            'string'            => ':attribute phải là chuỗi.',
            'exists'            => ':attribute không tồn tại.',
            'max'               => ':attribute không được vượt quá :max ký tự.',
            'min'               => ':attribute phải tối thiểu :min ký tự.',
            'unique'            => ':attribute đã tồn tại trong hệ thống.',
            'integer'           => ':attribute phải là số nguyên.',
            'in'                => ':attribute giá trị không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_admin'      => 'Mã Admin',
            'ho_ten'        => 'Họ và tên',
            'ho_va_ten'     => 'Họ và tên',
            'email'         => 'Email',
            'mat_khau'      => 'Mật khẩu',
            'so_dien_thoai' => 'Số điện thoại',
            'ma_chuc_vu'    => 'Chức vụ',
            'ma_nguoi_dung' => 'Mã người dùng liên kết',
            'tinh_trang'    => 'Tình trạng',
        ];
    }
}
