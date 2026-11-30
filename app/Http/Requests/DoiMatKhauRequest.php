<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoiMatKhauRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('current_password')) {
            $old = $this->mat_khau_cu ?? $this->old_password;
            if ($old !== null) {
                $this->merge(['current_password' => $old]);
            }
        }

        if (!$this->filled('new_password')) {
            $new = $this->mat_khau_moi ?? $this->password;
            if ($new !== null) {
                $this->merge(['new_password' => $new]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'min'      => ':attribute phải có tối thiểu :min ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'current_password' => 'Mật khẩu hiện tại',
            'new_password'     => 'Mật khẩu mới',
        ];
    }
}
