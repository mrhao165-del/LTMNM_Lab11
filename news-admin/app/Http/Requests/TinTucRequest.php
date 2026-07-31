<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TinTucRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = optional($this->route('tin'))->id;

        return [
            'tieude' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash', Rule::unique('tin_tucs', 'slug')->ignore($id)],
            'tomtat' => ['nullable', 'string', 'max:300'],
            'noidung' => ['required', 'string'],
            'ngaydang' => ['nullable', 'date'],
            'danhmuc_id' => ['nullable', 'exists:danh_mucs,id'],
            'trang_thai' => ['required', Rule::in(['draft', 'published'])],
            'hinhanh_up' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages()
    {
        return [
            'tieude.required' => 'Tiêu đề là bắt buộc.',
            'tieude.max' => 'Tiêu đề không được vượt quá 200 ký tự.',
            'tomtat.max' => 'Tóm tắt không được vượt quá 300 ký tự.',
            'noidung.required' => 'Nội dung là bắt buộc.',
            'trang_thai.required' => 'Vui lòng chọn trạng thái bài viết.',
            'hinhanh_up.image' => 'Tệp ảnh đại diện không hợp lệ.',
            'hinhanh_up.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png hoặc webp.',
            'hinhanh_up.max' => 'Dung lượng ảnh tối đa là 2MB.',
            'gallery.*.image' => 'Một tệp trong thư viện không phải là ảnh hợp lệ.',
            'gallery.*.max' => 'Mỗi ảnh trong thư viện không được vượt quá 2MB.',
        ];
    }
}
