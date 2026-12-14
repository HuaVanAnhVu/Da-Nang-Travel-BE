<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DangKyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('ho_va_ten') && is_string($this->ho_va_ten)) {
            $merged['ho_va_ten'] = trim($this->ho_va_ten);
        } elseif (!$this->filled('ho_va_ten') && $this->filled('ho_ten')) {
            $merged['ho_va_ten'] = trim((string) $this->ho_ten);
        }

        if ($this->has('email') && is_string($this->email)) {
            $merged['email'] = mb_strtolower(trim($this->email));
        }

        if ($this->has('so_dien_thoai') && is_string($this->so_dien_thoai)) {
            $sdt = preg_replace('/\s+/', '', trim($this->so_dien_thoai));
            $merged['so_dien_thoai'] = $sdt !== '' ? $sdt : null;
        }

        if ($this->has('ngay_sinh') && is_string($this->ngay_sinh)) {
            $ns = trim($this->ngay_sinh);
            $merged['ngay_sinh'] = $ns !== '' ? $ns : null;
        }

        if (!$this->filled('xac_nhan_mk')) {
            $confirm = $this->mat_khau_xac_nhan ?? $this->password_confirmation ?? null;
            if ($confirm !== null) {
                $merged['xac_nhan_mk'] = $confirm;
            }
        }

        if (!empty($merged)) {
            $this->merge($merged);
        }
    }

    public function rules(): array
    {
        return [
            'ho_va_ten'     => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'ngay_sinh'     => 'nullable|date|before_or_equal:today|after:1900-01-01',
            'mat_khau'      => 'required|string|min:6',
            'xac_nhan_mk'   => 'nullable|same:mat_khau',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'min'      => ':attribute phải có ít nhất :min ký tự.',
            'email'        => ':attribute không đúng định dạng email.',
            'unique'       => ':attribute đã tồn tại trên hệ thống.',
            'email.unique'    => 'Địa chỉ email này đã tồn tại trong bảng người dùng! Vui lòng chọn email khác hoặc đăng nhập.',
            'same'            => ':attribute không khớp với mật khẩu.',
            'date'            => ':attribute không đúng định dạng ngày hợp lệ.',
            'before_or_equal' => ':attribute không được lớn hơn ngày hiện tại.',
            'after'           => ':attribute không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ho_va_ten'     => 'Họ và tên',
            'email'         => 'Địa chỉ email',
            'so_dien_thoai' => 'Số điện thoại',
            'ngay_sinh'     => 'Ngày sinh',
            'mat_khau'      => 'Mật khẩu',
            'xac_nhan_mk'   => 'Xác nhận mật khẩu',
        ];
    }
}
