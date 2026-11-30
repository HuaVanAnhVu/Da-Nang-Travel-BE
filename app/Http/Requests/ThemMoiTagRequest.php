<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ten_the')) {
            $ten = $this->ten_tag ?? $this->name;
            if ($ten !== null) {
                $this->merge(['ten_the' => $ten]);
            }
        }
        if (!$this->filled('nhom_the') && $this->filled('category')) {
            $this->merge(['nhom_the' => $this->category]);
        }
    }

    public function rules(): array
    {
        return [
            'ten_the'  => 'required|string|max:50|unique:the_so_thichs,ten_the',
            'nhom_the' => 'nullable|string|max:50',
            'mo_ta'    => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'unique'   => ':attribute đã tồn tại trong hệ thống.',
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_the'  => 'Tên thẻ sở thích',
            'nhom_the' => 'Nhóm thẻ',
            'mo_ta'    => 'Mô tả thẻ',
        ];
    }
}
