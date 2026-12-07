<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckInDatTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->ma_ve ?? $this->code ?? $this->ma_dat_tour ?? $this->id ?? $this->ma_don ?? $this->ma_don_hang;
        if ($code !== null) {
            $clean = (string) preg_replace('/^(#|ETK-)+/i', '', trim((string) $code));
            $this->merge(['code' => $clean]);
        }
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'Mã vé / QR Code',
        ];
    }
}
