<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiTuyenDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('ma_tour')) {
            $this->merge(['ma_tour' => trim((string) $this->ma_tour)]);
        }
        if ($this->has('ma_dia_diem')) {
            $this->merge(['ma_dia_diem' => trim((string) $this->ma_dia_diem)]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_tour'     => 'required|string|exists:tour_du_lichs,ma_tour',
            'ma_dia_diem' => 'required|string|exists:dia_diems,ma_dia_diem',
            'thu_tu'      => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
            'min'      => ':attribute không được nhỏ hơn :min.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_tour'     => 'Mã tour du lịch',
            'ma_dia_diem' => 'Mã địa điểm',
            'thu_tu'      => 'Thứ tự điểm dừng',
        ];
    }
}
