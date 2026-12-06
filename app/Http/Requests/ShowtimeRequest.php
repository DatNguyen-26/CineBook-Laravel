<?php

namespace App\Http\Requests;

use App\Models\Movie;
use App\Models\Showtime;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ShowtimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền đã được middleware 'admin' kiểm tra
    }

    public function rules(): array
    {
        $startRules = ['required', 'date'];
        // Suất mới, hoặc sửa mà đổi giờ chiếu: phải ở tương lai (sửa giá/phòng của suất cũ vẫn được)
        if ($this->startTimeChanged($this->route('showtime'))) {
            $startRules[] = 'after:now';
        }

        return [
            'movie_id' => 'required|exists:movies,id,deleted_at,NULL',
            'room_id' => 'required|exists:rooms,id',
            'start_time' => $startRules,
            'price' => 'required|integer|min:0',
        ];
    }

    private function startTimeChanged(?Showtime $showtime): bool
    {
        if (! $showtime) {
            return true;
        }

        try {
            // so sánh đến phút (ô nhập giờ trên form không có giây)
            return Carbon::parse($this->input('start_time'))->format('Y-m-d H:i') !== $showtime->start_time->format('Y-m-d H:i');
        } catch (\Throwable) {
            return true;
        }
    }

    public function messages(): array
    {
        return [
            'movie_id.required' => 'Vui lòng chọn phim.',
            'room_id.required' => 'Vui lòng chọn phòng chiếu.',
            'start_time.required' => 'Vui lòng chọn giờ chiếu.',
            'start_time.date' => 'Giờ chiếu không hợp lệ.',
            'start_time.after' => 'Giờ chiếu phải sau thời điểm hiện tại.',
            'price.required' => 'Vui lòng nhập giá vé.',
            'price.integer' => 'Giá vé phải là số nguyên.',
        ];
    }

    // Các quy tắc nghiệp vụ cần truy vấn CSDL, chạy sau khi các rule cơ bản đã đạt
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $data = $this->only(['movie_id', 'room_id', 'start_time']); // đã qua rule cơ bản
            /** @var Showtime|null $showtime */
            $showtime = $this->route('showtime');

            // Suất đã có vé thì không được đổi phòng (sơ đồ ghế có thể khác)
            if ($showtime && $showtime->seats()->exists() && (int) $data['room_id'] !== (int) $showtime->room_id) {
                $validator->errors()->add('room_id', 'Suất chiếu đã có vé đặt, không thể đổi phòng.');

                return;
            }

            // Kiểm tra trùng giờ trong cùng phòng (thời lượng phim + 15 phút dọn phòng)
            $start = Carbon::parse($data['start_time']);
            $movie = Movie::query()->find($data['movie_id']);
            if (! $movie) {
                $validator->errors()->add('movie_id', 'Phim không tồn tại hoặc đã bị xóa.');

                return;
            }

            $end = $start->copy()->addMinutes($movie->duration + 15);

            $conflict = Showtime::with('movie')
                ->where('room_id', $data['room_id'])
                ->when($showtime, fn ($q) => $q->where('id', '!=', $showtime->id))
                ->where('start_time', '>', $start->copy()->subHours(12))
                ->where('start_time', '<', $end)
                ->get()
                ->first(function ($s) use ($start, $end) {
                    $sEnd = $s->start_time->copy()->addMinutes($s->movie->duration + 15);

                    return $start < $sEnd && $end > $s->start_time;
                });

            if ($conflict) {
                $validator->errors()->add('start_time', 'Phòng này đã có suất "'.$conflict->movie->title.'" lúc '
                    .$conflict->start_time->format('H:i d/m/Y').', bị trùng giờ.');
            }
        }];
    }
}
