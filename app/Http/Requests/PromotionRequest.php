<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    // Mã luôn viết hoa, bỏ khoảng trắng hai đầu trước khi kiểm tra
    protected function prepareForValidation(): void
    {
        $this->merge(['code' => strtoupper(trim((string) $this->input('code')))]);
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', 'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('promotions', 'code')->ignore($this->route('promotion')?->id)],
            'description' => 'nullable|string|max:255',
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => ['required', 'integer', 'min:1', $this->input('type') === 'percent' ? 'max:100' : 'max:10000000'],
            'max_discount' => 'nullable|integer|min:1',
            'min_order' => 'nullable|integer|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Vui lòng nhập mã khuyến mãi.',
            'code.regex' => 'Mã chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới (không dấu, không khoảng trắng).',
            'code.unique' => 'Mã khuyến mãi này đã tồn tại.',
            'type.required' => 'Vui lòng chọn loại giảm giá.',
            'value.required' => 'Vui lòng nhập mức giảm.',
            'value.min' => 'Mức giảm phải lớn hơn 0.',
            'value.max' => 'Mức giảm không hợp lệ (giảm % tối đa 100).',
            'ends_at.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ];
    }

    // Dữ liệu đã kiểm tra + các giá trị suy ra, dùng để lưu vào CSDL
    public function payload(): array
    {
        $data = $this->validated();
        $data['is_active'] = $this->boolean('is_active');

        // Trần giảm chỉ có nghĩa với loại phần trăm
        if ($data['type'] !== 'percent') {
            $data['max_discount'] = null;
        }

        return $data;
    }
}
