<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoiTacRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_doi_tac') && $this->filled('id')) {
            $this->merge(['ma_doi_tac' => $this->id]);
        }
        if (!$this->filled('ten_cong_ty')) {
            $ten = $this->ten_doi_tac ?? $this->companyName;
            if ($ten !== null) {
                $this->merge(['ten_cong_ty' => $ten]);
            }
        }
        if (!$this->filled('email_lien_he') && $this->filled('email')) {
            $this->merge(['email_lien_he' => $this->email]);
        }
        if (!$this->filled('dia_chi') && $this->filled('address')) {
            $this->merge(['dia_chi' => $this->address]);
        }
    }

    public function rules(): array
    {
        $id = $this->ma_doi_tac ?? $this->id;

        return [
            'ma_doi_tac'               => 'required|string|exists:ho_so_doi_tacs,ma_doi_tac',
            'ten_cong_ty'              => 'required|string|max:255',
            'ma_so_thue'               => 'nullable|string|max:50|unique:ho_so_doi_tacs,ma_so_thue,' . $id . ',ma_doi_tac',
            'ma_nguoi_dai_dien'        => 'nullable|string|exists:nguoi_dungs,ma_nguoi_dung',
            'email_lien_he'            => 'nullable|email|max:255',
            'so_dien_thoai'            => 'nullable|string|max:20',
            'dia_chi'                  => 'nullable|string|max:255',
            'giay_phep_kinh_doanh_url' => 'nullable|string|max:255',
            'ngan_hang_ten'            => 'nullable|string|max:100',
            'ngan_hang_so_tk'          => 'nullable|string|max:50',
            'ngan_hang_chu_tk'         => 'nullable|string|max:255',
            'ngan_hang_chi_nhanh'      => 'nullable|string|max:255',
            'trang_thai'               => 'nullable|integer|in:0,1',
            'trang_thai_duyet'         => 'nullable|string|max:20',
            'ly_do_tu_choi'            => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'email'    => ':attribute không đúng định dạng email.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'integer'  => ':attribute phải là số nguyên.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'unique'   => ':attribute đã tồn tại trong hệ thống.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
            'in'       => ':attribute giá trị không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_doi_tac'               => 'Mã đối tác',
            'ten_cong_ty'              => 'Tên công ty / Đối tác',
            'ma_so_thue'               => 'Mã số thuế',
            'ma_nguoi_dai_dien'        => 'Người đại diện',
            'email_lien_he'            => 'Email liên hệ',
            'so_dien_thoai'            => 'Số điện thoại',
            'dia_chi'                  => 'Địa chỉ',
            'giay_phep_kinh_doanh_url' => 'Giấy phép kinh doanh',
            'trang_thai'               => 'Trạng thái hoạt động',
            'trang_thai_duyet'         => 'Trạng thái duyệt',
            'ly_do_tu_choi'            => 'Lý do từ chối',
        ];
    }
}
