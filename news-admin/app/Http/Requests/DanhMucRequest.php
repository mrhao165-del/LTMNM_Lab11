<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DanhMucRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = optional($this->route('danhmuc'))->id;

        return [
            'ten' => ['required', 'string', 'max:150', Rule::unique('danh_mucs', 'ten')->ignore($id)],
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash', Rule::unique('danh_mucs', 'slug')->ignore($id)],
        ];
    }

    public function messages()
    {
        return [
            'ten.required' => 'Tên danh mục là bắt buộc.',
            'ten.unique' => 'Tên danh mục đã tồn tại.',
            'slug.alpha_dash' => 'Slug chỉ gồm chữ, số, gạch ngang hoặc gạch dưới.',
            'slug.unique' => 'Slug đã tồn tại.',
        ];
    }
}
