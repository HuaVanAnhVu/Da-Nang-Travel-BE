<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNguoiDungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (!$this->has('id') && $this->has('ma_nguoi_dung')) {
            $this->merge(['id' => $this->ma_nguoi_dung]);
        }

        // Làm sạch giá trị rỗng/null dạng chuỗi khi client gửi qua FormData
        foreach (['so_dien_thoai', 'dia_chi', 'ngay_sinh', 'mat_khau'] as $field) {
            if ($this->has($field) && in_array($this->input($field), ['null', 'undefined'], true)) {
                $this->merge([$field => null]);
            }
        }

        if (!$this->hasFile('anh_dai_dien') && $this->has('anh_dai_dien')) {
            if (in_array($this->input('anh_dai_dien'), ['null', 'undefined'], true)) {
                $this->merge(['anh_dai_dien' => null]);
            }
        }
    }

    public function rules(): array
    {
        $id = $this->id ?? $this->ma_nguoi_dung;
        $anhRule = $this->hasFile('anh_dai_dien')
            ? 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120'
            : 'nullable|string|max:255';

        return [
            'id'               => 'required|string|exists:nguoi_dungs,ma_nguoi_dung',
            'ho_va_ten'        => 'required|string|max:255',
            'email'            => 'required|email|max:255|unique:nguoi_dungs,email,' . $id . ',ma_nguoi_dung',
            'so_dien_thoai'    => 'nullable|string|max:20',
            'dia_chi'          => 'nullable|string|max:255',
            'ngay_sinh'        => 'nullable|date',
            'mat_khau'         => 'nullable|string|min:6',
            'anh_dai_dien'     => $anhRule,
            'xoa_anh_dai_dien' => 'nullable|boolean',
            'trang_thai'       => 'nullable',
            'is_kich_hoat'     => 'nullable',
            'is_xac_thuc'      => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required'        => 'Mã người dùng không được để trống.',
            'id.exists'          => 'Người dùng không tồn tại trên hệ thống.',
            'required'           => ':attribute không được để trống.',
            'string'             => ':attribute phải là chuỗi ký tự.',
            'max'                => ':attribute không được vượt quá :max ký tự.',
            'min'                => ':attribute phải có ít nhất :min ký tự.',
            'email'              => ':attribute không đúng định dạng email.',
            'unique'             => ':attribute đã tồn tại trên hệ thống.',
            'date'               => ':attribute không đúng định dạng ngày tháng.',
            'integer'            => ':attribute phải là số nguyên.',
            'boolean'            => ':attribute không hợp lệ.',
            'anh_dai_dien.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'anh_dai_dien.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng: jpeg, png, jpg, gif, webp.',
            'anh_dai_dien.max'   => $this->hasFile('anh_dai_dien')
                ? 'Dung lượng ảnh đại diện không được vượt quá 5MB.'
                : 'Đường dẫn ảnh đại diện không được vượt quá 255 ký tự.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id'               => 'Mã người dùng',
            'ho_va_ten'        => 'Họ và tên',
            'email'            => 'Địa chỉ email',
            'so_dien_thoai'    => 'Số điện thoại',
            'dia_chi'          => 'Địa chỉ',
            'ngay_sinh'        => 'Ngày sinh',
            'mat_khau'         => 'Mật khẩu',
            'anh_dai_dien'     => 'Ảnh đại diện',
            'xoa_anh_dai_dien' => 'Tùy chọn xóa ảnh đại diện',
            'trang_thai'       => 'Trạng thái',
        ];
    }
}
