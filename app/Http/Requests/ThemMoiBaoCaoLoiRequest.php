<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiBaoCaoLoiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('loai') && !$this->has('loai_ly_do')) {
            $this->merge(['loai_ly_do' => $this->loai]);
        }
        if ($this->has('trang_thai') && !$this->has('trang_thai_xu_ly')) {
            $this->merge(['trang_thai_xu_ly' => $this->trang_thai]);
        }
        if ($this->has('phan_hoi_admin') && !$this->has('ket_qua_xu_ly')) {
            $this->merge(['ket_qua_xu_ly' => $this->phan_hoi_admin]);
        }
    }

    public function rules(): array
    {
        return [
            'nguoi_bao_cao_id' => 'nullable|string|exists:nguoi_dungs,ma_nguoi_dung',
            'ma_dia_diem'      => 'nullable|string|exists:dia_diems,ma_dia_diem',
            'ma_tour'          => 'nullable|string|exists:tour_du_lichs,ma_tour',
            'ma_danh_gia'      => 'nullable|string|exists:danh_gias,ma_danh_gia',
            'loai_ly_do'       => 'nullable|string|max:50',
            'mo_ta'            => 'required|string',
            'trang_thai_xu_ly' => 'nullable|string|max:20',
            'ket_qua_xu_ly'    => 'nullable|string',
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
            'nguoi_bao_cao_id' => 'Người báo cáo',
            'ma_dia_diem'      => 'Địa điểm',
            'ma_tour'          => 'Tour du lịch',
            'ma_danh_gia'      => 'Đánh giá',
            'loai_ly_do'       => 'Loại lý do vi phạm',
            'mo_ta'            => 'Mô tả chi tiết vi phạm',
            'trang_thai_xu_ly' => 'Trạng thái xử lý',
            'ket_qua_xu_ly'    => 'Kết quả xử lý',
        ];
    }
}
