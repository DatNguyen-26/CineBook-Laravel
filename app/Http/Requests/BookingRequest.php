<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Chỉ chấp nhận mã ghế thuộc sơ đồ của phòng chiếu này
        $validCodes = $this->route('showtime')?->room?->seatCodes() ?? [];

        return [
            'seats' => 'required|array|min:1|max:8',
            'seats.*' => ['required', 'distinct', Rule::in($validCodes)],
        ];
    }

    public function messages(): array
    {
        return [
            'seats.required' => 'Vui lòng chọn ít nhất 1 ghế.',
            'seats.max' => 'Mỗi lần đặt tối đa 8 ghế.',
            'seats.*.in' => 'Mã ghế không hợp lệ.',
            'seats.*.distinct' => 'Có ghế bị chọn trùng.',
        ];
    }
}
