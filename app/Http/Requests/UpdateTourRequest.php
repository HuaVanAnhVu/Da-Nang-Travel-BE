<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_tour') && $this->filled('id')) {
            $this->merge(['ma_tour' => $this->id]);
        }
        if (!$this->filled('ten_tour') && $this->filled('name')) {
            $this->merge(['ten_tour' => $this->name]);
        }
        if (!$this->filled('gia_nguoi_lon')) {
            $gia = $this->gia_tour ?? $this->gia_khoi_hanh;
            if ($gia !== null) {
                $this->merge(['gia_nguoi_lon' => $gia]);
            }
        }
        if (!$this->filled('hinh_anh') && $this->filled('hinh_anh_dai_dien')) {
            $this->merge(['hinh_anh' => $this->hinh_anh_dai_dien]);
        }
        if (!$this->has('trang_thai') && $this->has('trang_thai_hien_thi')) {
            $this->merge(['trang_thai' => $this->trang_thai_hien_thi]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_tour'                => 'required|string|exists:tour_du_lichs,ma_tour',
            'ma_doi_tac'             => 'nullable|string|exists:ho_so_doi_tacs,ma_doi_tac',
            'ten_tour'               => 'required|string|max:255',
            'hinh_anh'               => 'nullable|string',
            'mo_ta'                  => 'nullable|string',
            'so_ngay'                => 'nullable|integer|min:1',
            'gia_nguoi_lon'          => 'nullable|numeric|min:0',
            'gia_tre_em'             => 'nullable|numeric|min:0',
            'gia_em_be'              => 'nullable|numeric|min:0',
            'diem_tap_trung'         => 'nullable|string|max:255',
            'vi_tri_cu_the'          => 'nullable|string|max:255',
            'noi_dung_bao_gom'       => 'nullable|string',
            'noi_dung_khong_bao_gom' => 'nullable|string',
            'trang_thai_duyet'       => 'nullable|string|max:20',
            'trang_thai'             => 'nullable|integer|in:0,1',
            'ly_do_tu_choi'          => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'numeric'  => ':attribute phải là định dạng số.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'min'      => ':attribute phải có giá trị tối thiểu là :min.',
            'integer'  => ':attribute phải là số nguyên.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
            'in'       => ':attribute giá trị không hợp lệ.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_tour'                => 'Mã tour',
            'ma_doi_tac'             => 'Đối tác',
            'ten_tour'               => 'Tên tour',
            'hinh_anh'               => 'Hình ảnh đại diện',
            'mo_ta'                  => 'Mô tả',
            'so_ngay'                => 'Số ngày',
            'gia_nguoi_lon'          => 'Giá người lớn',
            'gia_tre_em'             => 'Giá trẻ em',
            'gia_em_be'              => 'Giá em bé',
            'diem_tap_trung'         => 'Điểm tập trung',
            'vi_tri_cu_the'          => 'Vị trí cụ thể',
            'noi_dung_bao_gom'       => 'Nội dung bao gồm',
            'noi_dung_khong_bao_gom' => 'Nội dung không bao gồm',
            'trang_thai_duyet'       => 'Trạng thái duyệt',
            'trang_thai'             => 'Trạng thái hiển thị',
            'ly_do_tu_choi'          => 'Lý do từ chối',
        ];
    }
}
