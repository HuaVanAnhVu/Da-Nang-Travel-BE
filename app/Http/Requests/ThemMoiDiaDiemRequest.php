<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemMoiDiaDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ten_dia_diem') && $this->filled('name')) {
            $this->merge(['ten_dia_diem' => $this->name]);
        }
        if (!$this->filled('dia_chi') && $this->filled('address')) {
            $this->merge(['dia_chi' => $this->address]);
        }
        if (!$this->filled('mo_ta') && $this->filled('the_phu')) {
            $this->merge(['mo_ta' => $this->the_phu]);
        }
        if (!$this->filled('mo_ta') && $this->filled('subTag')) {
            $this->merge(['mo_ta' => $this->subTag]);
        }
        if (!$this->filled('hinh_anh') && $this->filled('image')) {
            $this->merge(['hinh_anh' => $this->image]);
        }
        if (!$this->has('gia_tham_khao') && $this->has('price') && is_numeric($this->price)) {
            $this->merge(['gia_tham_khao' => $this->price]);
        }
        if (!$this->filled('link_dat_phong') && $this->filled('booking_link')) {
            $this->merge(['link_dat_phong' => $this->booking_link]);
        }
        if (!$this->filled('link_dat_phong') && $this->filled('hotel_link')) {
            $this->merge(['link_dat_phong' => $this->hotel_link]);
        }
        if ($this->filled('category') && !$this->filled('ma_danh_muc')) {
            $cat = \App\Models\DanhMucDiaDiem::where('ten_danh_muc', $this->category)->first();
            if ($cat) {
                $this->merge(['ma_danh_muc' => $cat->ma_danh_muc]);
            }
        }
        if ($this->filled('ma_danh_muc') && !is_numeric($this->ma_danh_muc)) {
            $cat = \App\Models\DanhMucDiaDiem::where('ten_danh_muc', $this->ma_danh_muc)->first();
            if ($cat) {
                $this->merge(['ma_danh_muc' => $cat->ma_danh_muc]);
            }
        }
        if ($this->filled('district') && !$this->filled('ma_huyen_cu')) {
            $huyen = \Illuminate\Support\Facades\DB::table('quan_huyens')->where('ten_huyen', $this->district)->first();
            if ($huyen) {
                $this->merge(['ma_huyen_cu' => $huyen->ma_huyen]);
            }
        }
        if (!$this->filled('ma_huyen_cu') && $this->filled('ma_huyen')) {
            $this->merge(['ma_huyen_cu' => $this->ma_huyen]);
        }
        if (!$this->filled('ma_danh_muc')) {
            $this->merge(['ma_danh_muc' => 1]);
        }
        if (!$this->filled('ma_xa')) {
            $this->merge(['ma_xa' => '20198']); // Phường Hải Châu 1
        }
        if ((!$this->filled('vi_do') || !$this->filled('kinh_do')) && $this->filled('toa_do')) {
            if (preg_match('/([0-9.]+)[^0-9.]+([0-9.]+)/', $this->toa_do, $m)) {
                $this->merge(['vi_do' => (float)$m[1], 'kinh_do' => (float)$m[2]]);
            }
        }
        if (!$this->filled('kinh_do')) {
            $this->merge(['kinh_do' => 108.2022]);
        }
        if (!$this->filled('vi_do')) {
            $this->merge(['vi_do' => 16.0544]);
        }
    }

    public function rules(): array
    {
        return [
            'ten_dia_diem'         => 'required|string|max:255',
            'ma_danh_muc'          => 'required|string|exists:danh_muc_dia_diems,ma_danh_muc',
            'ma_xa'                => 'required|string|max:10|exists:xa_phuongs,ma_xa',
            'ma_huyen_cu'          => 'nullable|string|max:10|exists:quan_huyens,ma_huyen',
            'dia_chi'              => 'required|string|max:255',
            'kinh_do'              => 'required|numeric|between:-180,180',
            'vi_do'                => 'required|numeric|between:-90,90',
            'hinh_anh'             => 'nullable',
            'file_hinh_anh'        => 'nullable|file|image|max:10240',
            'the_so_thich'         => 'nullable',
            'mo_ta'                => 'nullable|string',
            'osm_id'               => 'nullable|string|max:100',
            'gio_mo_cua'           => ['nullable'],
            'gio_dong_cua'         => ['nullable'],
            'gia_tham_khao'        => 'nullable|numeric|min:0',
            'link_dat_phong'       => 'nullable|string|max:1000',
            'thoi_luong_tham_quan' => 'nullable|integer|min:1',
            'trang_thai_duyet'     => 'nullable|string|in:cho_duyet,da_duyet,tu_choi,can_bo_sung',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'integer'  => ':attribute phải là số nguyên.',
            'numeric'  => ':attribute phải là định dạng số.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'min'      => ':attribute phải có giá trị tối thiểu là :min.',
            'between'  => ':attribute phải nằm trong khoảng :min đến :max.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
            'in'       => ':attribute không hợp lệ.',
            'regex'    => ':attribute không đúng định dạng giờ (HH:MM hoặc HH:MM:SS).',
        ];
    }

    public function attributes(): array
    {
        return [
            'ten_dia_diem'         => 'Tên địa điểm',
            'ma_danh_muc'          => 'Danh mục địa điểm',
            'ma_xa'                => 'Mã xã/phường',
            'ma_huyen_cu'          => 'Mã quận/huyện cũ',
            'hinh_anh'             => 'Hình ảnh',
            'mo_ta'                => 'Mô tả',
            'dia_chi'              => 'Địa chỉ',
            'kinh_do'              => 'Kinh độ',
            'vi_do'                => 'Vĩ độ',
            'osm_id'               => 'Mã OpenStreetMap',
            'gio_mo_cua'           => 'Giờ mở cửa',
            'gio_dong_cua'         => 'Giờ đóng cửa',
            'gia_tham_khao'        => 'Giá tham khảo',
            'link_dat_phong'       => 'Link đặt phòng khách sạn',
            'thoi_luong_tham_quan' => 'Thời lượng tham quan',
            'trang_thai_duyet'     => 'Trạng thái duyệt',
        ];
    }
}
