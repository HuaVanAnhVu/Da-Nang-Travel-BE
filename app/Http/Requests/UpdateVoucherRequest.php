<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVoucherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $code = $this->ma_giam_gia ?? $this->ma_voucher;
        if ($code) {
            $this->merge(['ma_giam_gia' => strtoupper(trim($code))]);
        }

        if ($this->has('don_toi_thieu') && !$this->has('gia_tri_don_toi_thieu')) {
            $this->merge(['gia_tri_don_toi_thieu' => $this->don_toi_thieu]);
        }

        if ($this->has('so_luong') && !$this->has('gioi_han_su_dung')) {
            $this->merge(['gioi_han_su_dung' => $this->so_luong]);
        }

        if ($this->has('trang_thai') && !$this->has('trang_thai_kich_hoat')) {
            $this->merge(['trang_thai_kich_hoat' => $this->trang_thai]);
        }
    }

    public function rules(): array
    {
        $id = $this->ma_voucher ?? $this->id;

        return [
            'ma_voucher'            => 'nullable',
            'id'                    => 'nullable',
            'ma_giam_gia'           => 'required|string|max:50|unique:vouchers,ma_giam_gia,' . $id . ',ma_voucher',
            'loai_giam_gia'         => 'required|string|in:phan_tram,tien_mat',
            'gia_tri_giam'          => 'required|numeric|min:0',
            'gia_tri_don_toi_thieu' => 'nullable|numeric|min:0',
            'giam_toi_da'           => 'nullable|numeric|min:0',
            'gioi_han_su_dung'      => 'nullable|integer|min:0',
            'ngay_bat_dau'          => 'nullable|date',
            'ngay_ket_thuc'         => 'nullable|date',
            'trang_thai_kich_hoat'  => 'nullable',
            'ma_doi_tac'            => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'unique'   => ':attribute đã tồn tại trong hệ thống.',
            'numeric'  => ':attribute phải là số.',
            'integer'  => ':attribute phải là số nguyên.',
            'min'      => ':attribute không được nhỏ hơn :min.',
            'date'     => ':attribute phải đúng định dạng ngày tháng.',
            'in'       => ':attribute phải là phan_tram hoặc tien_mat.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_giam_gia'           => 'Mã voucher',
            'ma_doi_tac'            => 'Mã đối tác',
            'loai_giam_gia'         => 'Loại giảm giá',
            'gia_tri_giam'          => 'Giá trị giảm',
            'giam_toi_da'           => 'Giảm tối đa',
            'gia_tri_don_toi_thieu' => 'Đơn tối thiểu',
            'gioi_han_su_dung'      => 'Số lượng mã',
            'ngay_bat_dau'          => 'Ngày bắt đầu',
            'ngay_ket_thuc'         => 'Ngày kết thúc',
            'trang_thai_kich_hoat'  => 'Trạng thái kích hoạt',
        ];
    }
}
