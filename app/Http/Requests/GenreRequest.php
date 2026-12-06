<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('genres', 'name')->ignore($this->route('genre')?->id)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên thể loại.',
            'name.max' => 'Tên thể loại tối đa 50 ký tự.',
            'name.unique' => 'Thể loại này đã tồn tại.',
        ];
    }
}
