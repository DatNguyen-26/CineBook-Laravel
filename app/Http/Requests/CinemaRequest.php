<?php

namespace App\Http\Requests;

use App\Models\Cinema;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CinemaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    public function rules(): array
    {
        return [
            'brand' => ['required', Rule::in(array_keys(Cinema::BRANDS))],
            'name' => 'required|string|max:120',
            'city_id' => 'required|exists:cities,id',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|required_with:longitude|numeric|between:-90,90',
            'longitude' => 'nullable|required_with:latitude|numeric|between:-180,180',
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 .()+-]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand.required' => 'Vui lòng chọn cụm rạp.',
            'brand.in' => 'Cụm rạp không hợp lệ.',
            'name.required' => 'Vui lòng nhập tên rạp.',
            'city_id.required' => 'Vui lòng chọn tỉnh/thành phố.',
            'address.required' => 'Vui lòng nhập địa chỉ rạp.',
            'latitude.required_with' => 'Nhập đủ cả vĩ độ và kinh độ (hoặc để trống cả hai).',
            'longitude.required_with' => 'Nhập đủ cả vĩ độ và kinh độ (hoặc để trống cả hai).',
            'latitude.between' => 'Vĩ độ phải từ -90 đến 90.',
            'longitude.between' => 'Kinh độ phải từ -180 đến 180.',
            'latitude.numeric' => 'Vĩ độ phải là số.',
            'longitude.numeric' => 'Kinh độ phải là số.',
            'phone.regex' => 'Số điện thoại không hợp lệ.',
        ];
    }
}
