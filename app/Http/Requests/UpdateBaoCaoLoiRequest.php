<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBaoCaoLoiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_bao_cao') && $this->filled('id')) {
            $this->merge(['ma_bao_cao' => $this->id]);
        }
        if ($this->has('trang_thai') && !$this->has('trang_thai_xu_ly')) {
            $this->merge(['trang_thai_xu_ly' => $this->trang_thai]);
        }
        if ($this->has('phan_hoi_admin') && !$this->has('ket_qua_xu_ly')) {
            $this->merge(['ket_qua_xu_ly' => $this->phan_hoi_admin]);
        }
        if ($this->has('ma_admin_xu_ly') && !$this->has('nguoi_xu_ly_id')) {
            $this->merge(['nguoi_xu_ly_id' => $this->ma_admin_xu_ly]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_bao_cao'       => 'required|string|exists:bao_cao_vi_phams,ma_bao_cao',
            'trang_thai_xu_ly' => 'required|string|max:20',
            'ket_qua_xu_ly'    => 'nullable|string',
            'nguoi_xu_ly_id'   => 'nullable|string|exists:admins,ma_admin',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'integer'  => ':attribute phải là số nguyên.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_bao_cao'       => 'Mã báo cáo vi phạm',
            'trang_thai_xu_ly' => 'Trạng thái xử lý',
            'ket_qua_xu_ly'    => 'Nội dung kết quả xử lý',
            'nguoi_xu_ly_id'   => 'Quản trị viên xử lý',
        ];
    }
}
