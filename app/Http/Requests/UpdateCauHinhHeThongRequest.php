<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCauHinhHeThongRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'configs'                  => 'required_without:preference_weight|array',
            'configs.*.khoa_cau_hinh'  => 'required_with:configs|string|max:100',
            'configs.*.gia_tri'        => 'required_with:configs',
            'preference_weight'        => 'required_without:configs|numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'required_without'         => ':attribute không được để trống.',
            'required_with'            => ':attribute không được để trống.',
            'array'                    => ':attribute phải là danh sách hợp lệ.',
            'string'                   => ':attribute phải là chuỗi ký tự.',
            'configs.*.khoa_cau_hinh.max' => ':attribute không được vượt quá :max ký tự.',
            'preference_weight.max'    => ':attribute không được vượt quá :max.',
            'numeric'                  => ':attribute phải là định dạng số.',
            'min'                      => ':attribute phải có giá trị tối thiểu là :min.',
        ];
    }

    public function attributes(): array
    {
        return [
            'configs'                 => 'Danh sách cấu hình hệ thống',
            'configs.*.khoa_cau_hinh' => 'Khóa cấu hình',
            'configs.*.gia_tri'       => 'Giá trị cấu hình',
            'preference_weight'       => 'Trọng số sở thích AI',
        ];
    }
}
