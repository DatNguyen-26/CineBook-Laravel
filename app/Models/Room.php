<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['cinema_id', 'name', 'seat_rows', 'seats_per_row'];

    // Luôn nạp kèm rạp để in được "Tên rạp · Tên phòng" mà không bị N+1
    protected $with = ['cinema'];

    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }

    // $room->capacity
    public function getCapacityAttribute(): int
    {
        return $this->seat_rows * $this->seats_per_row;
    }

    // ['A', 'B', 'C', ...] theo số hàng
    public function rowLetters(): array
    {
        return array_slice(range('A', 'Z'), 0, $this->seat_rows);
    }

    // ['A1', 'A2', ..., 'E8'] toàn bộ mã ghế hợp lệ của phòng
    public function seatCodes(): array
    {
        $codes = [];
        foreach ($this->rowLetters() as $row) {
            for ($n = 1; $n <= $this->seats_per_row; $n++) {
                $codes[] = $row.$n;
            }
        }

        return $codes;
    }

    // Để các view dùng {{ $showtime->room }} in ra "Tên rạp · Tên phòng"
    public function __toString(): string
    {
        return $this->cinema ? $this->cinema->name.' · '.$this->name : (string) $this->name;
    }
}
