<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class XacNhanDatTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $raw = $this->ma_dat_tour ?? $this->id ?? $this->ma_don ?? $this->code ?? $this->ma_ve;
        if ($raw !== null) {
            $clean = (string) preg_replace('/^(#|ETK-)+/i', '', trim((string) $raw));
            $this->merge(['ma_dat_tour' => $clean]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_dat_tour' => 'required|string|exists:dat_tours,ma_dat_tour',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_dat_tour' => 'Mã đơn đặt tour',
        ];
    }
}
