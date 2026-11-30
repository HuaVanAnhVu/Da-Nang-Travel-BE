<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHoSoDoanhNghiepRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ten_cong_ty') && $this->filled('ten_phap_nhan')) {
            $this->merge(['ten_cong_ty' => $this->ten_phap_nhan]);
        }
    }

    public function rules(): array
    {
        return [
            'ten_cong_ty'         => 'required|string|max:255',
            'ma_so_thue'          => 'nullable|string|max:50',
            'dia_chi'             => 'nullable|string|max:255',
            'vi_do'               => 'nullable|numeric',
            'kinh_do'             => 'nullable|numeric',
            'email_lien_he'       => 'nullable|email|max:100',
            'website'             => 'nullable|string|max:255',
            'so_dien_thoai'       => 'nullable|string|max:20',
            'dien_thoai_ban'      => 'nullable|string|max:50',
            'hotline_dieu_hanh'   => 'nullable|string|max:50',
            'nguoi_dai_dien'      => 'nullable|string|max:150',
            'chuc_vu'             => 'nullable|string|max:100',
            'so_giay_phep'        => 'nullable|string|max:100',
            'pham_vi_hoat_dong'   => 'nullable|string|max:255',
            'ngan_hang_ten'       => 'nullable|string|max:100',
            'ngan_hang_so_tk'     => 'nullable|string|max:50',
            'ngan_hang_chu_tk'    => 'nullable|string|max:255',
            'ngan_hang_chi_nhanh' => 'nullable|string|max:255',
            'gio_mo_cua'          => 'nullable|string|max:100',
            'gioi_thieu'          => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'email'    => ':attribute không đúng định dạng email.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_cong_ty'   => 'Tên doanh nghiệp',
            'ma_so_thue'    => 'Mã số thuế',
            'dia_chi'       => 'Địa chỉ trụ sở',
            'email_lien_he' => 'Email liên hệ',
            'so_dien_thoai' => 'Số điện thoại liên hệ',
        ];
    }
}
