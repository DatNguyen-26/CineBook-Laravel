<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $fillable = ['user_id', 'showtime_id', 'total_price', 'payment_method', 'payment_status', 'paid_at'];

    protected $casts = ['paid_at' => 'datetime', 'cancelled_at' => 'datetime', 'showtime_start_snapshot' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Booking $booking): void {
            $showtime = Showtime::with(['movie', 'room.cinema'])->find($booking->showtime_id);
            $user = User::find($booking->user_id);

            if ($user) {
                $booking->customer_name_snapshot ??= $user->name;
                $booking->customer_email_snapshot ??= $user->email;
            }

            if (! $showtime) {
                return;
            }

            $booking->movie_title_snapshot ??= $showtime->movie?->title;
            $booking->movie_id_snapshot ??= $showtime->movie_id;
            $booking->cinema_name_snapshot ??= $showtime->room?->cinema?->name;
            $booking->room_name_snapshot ??= $showtime->room?->name;
            $booking->showtime_start_snapshot ??= $showtime->start_time;
            $booking->ticket_price_snapshot ??= $showtime->price;
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    public function seats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function paymentEvents(): HasMany
    {
        return $this->hasMany(BookingPaymentEvent::class)->orderBy('recorded_at');
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isCancelled(): bool
    {
        return $this->cancelled_at !== null;
    }

    public function cancel(): bool
    {
        return DB::transaction(function (): bool {
            $booking = static::query()->lockForUpdate()->find($this->getKey());

            if (! $booking || $booking->isPaid() || $booking->isCancelled()) {
                return false;
            }

            $booking->forceFill(['cancelled_at' => now()])->save();
            $booking->seats()->where('seat_claim_key', 1)->update(['seat_claim_key' => null]);
            $this->setAttribute('cancelled_at', $booking->cancelled_at);

            return true;
        });
    }

    // Thời điểm hết hạn giữ ghế của đơn chưa thanh toán (null nếu đã thanh toán)
    public function expiresAt(): ?Carbon
    {
        if ($this->isPaid() || $this->isCancelled()) {
            return null;
        }

        $created = $this->created_at ?? now();
        $hold = $created->copy()->addMinutes((int) config('cinema.hold_minutes', 15));

        $expiry = match ($this->payment_method) {
            'transfer' => $created->copy()->addMinutes((int) config('cinema.transfer_hold_minutes', 60)),
            'counter' => max($hold, ($this->showtime_start_snapshot ?? $this->showtime->start_time)->copy()
                ->subMinutes((int) config('cinema.counter_deadline_minutes', 30))),
            default => $hold,
        };

        // Không giữ ghế quá giờ chiếu
        $start = $this->showtime_start_snapshot ?? $this->showtime->start_time;

        return $expiry->greaterThan($start) ? $start->copy() : $expiry;
    }

    public function isExpired(): bool
    {
        return $this->expiresAt()?->isPast() ?? false;
    }

    // Xóa các đơn chưa thanh toán đã hết hạn giữ ghế (ghế và lượt dùng mã được trả lại). Trả về số đơn đã xóa.
    public static function releaseExpired(): int
    {
        $released = 0;

        static::query()->with('showtime')->where('payment_status', 'unpaid')->whereNull('cancelled_at')
            ->chunkById(200, function ($bookings) use (&$released) {
                foreach ($bookings as $booking) {
                    if ($booking->isExpired()) {
                        if ($booking->cancel()) {
                            $released++;
                        }
                    }
                }
            });

        return $released;
    }

    // Nội dung chuyển khoản, ví dụ CB12
    public function getTransferCodeAttribute(): string
    {
        return 'CB'.$this->id;
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'transfer' => 'Chuyển khoản',
            'counter' => 'Thanh toán tại quầy',
            default => 'Chưa chọn',
        };
    }
}
