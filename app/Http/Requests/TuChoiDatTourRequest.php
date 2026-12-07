<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TuChoiDatTourRequest extends FormRequest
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

        if (!$this->filled('ly_do') && $this->filled('ly_do_tu_choi')) {
            $this->merge(['ly_do' => $this->ly_do_tu_choi]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_dat_tour' => 'required|string|exists:dat_tours,ma_dat_tour',
            'ly_do'       => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_dat_tour' => 'Mã đơn đặt tour',
            'ly_do'       => 'Lý do từ chối',
        ];
    }
}
