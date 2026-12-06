<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MovieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'genre_id' => 'required|exists:genres,id',
            'duration' => 'required|integer|min:1|max:500',
            'release_date' => 'nullable|date',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên phim.',
            'genre_id.required' => 'Vui lòng chọn thể loại.',
            'duration.required' => 'Vui lòng nhập thời lượng.',
            'duration.integer' => 'Thời lượng phải là số nguyên (phút).',
            'poster.image' => 'Poster phải là file ảnh.',
            'poster.max' => 'Poster tối đa 2MB.',
        ];
    }
}
