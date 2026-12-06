<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    public function rules(): array
    {
        return [
            'cinema_id' => 'required|exists:cinemas,id',
            // tên phòng chỉ cần duy nhất trong 1 rạp
            'name' => ['required', 'string', 'max:50', Rule::unique('rooms', 'name')
                ->where('cinema_id', $this->input('cinema_id'))
                ->ignore($this->route('room')?->id)],
            'seat_rows' => 'required|integer|between:1,10',
            'seats_per_row' => 'required|integer|between:1,20',
        ];
    }

    public function messages(): array
    {
        return [
            'cinema_id.required' => 'Vui lòng chọn rạp.',
            'name.required' => 'Vui lòng nhập tên phòng.',
            'name.unique' => 'Rạp này đã có phòng trùng tên.',
            'seat_rows.required' => 'Vui lòng nhập số hàng ghế.',
            'seat_rows.between' => 'Số hàng ghế từ 1 đến 10.',
            'seats_per_row.required' => 'Vui lòng nhập số ghế mỗi hàng.',
            'seats_per_row.between' => 'Số ghế mỗi hàng từ 1 đến 20.',
        ];
    }
}
