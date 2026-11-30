<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhanHoiDanhGiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_danh_gia') && $this->filled('id')) {
            $this->merge(['ma_danh_gia' => $this->id]);
        }

        if (!$this->filled('phan_hoi')) {
            $content = $this->noi_dung_phan_hoi ?? $this->noi_dung;
            if ($content !== null) {
                $this->merge(['phan_hoi' => $content]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'ma_danh_gia' => 'required|string|exists:danh_gias,ma_danh_gia',
            'phan_hoi'    => 'required|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'integer'  => ':attribute phải là số nguyên.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'exists'   => ':attribute không tồn tại trên hệ thống.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_danh_gia' => 'Mã đánh giá',
            'phan_hoi'    => 'Nội dung phản hồi',
        ];
    }
}
