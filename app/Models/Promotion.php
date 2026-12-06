<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value', 'max_discount', 'min_order',
        'usage_limit', 'starts_at', 'ends_at', 'is_active',
    ];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Số lượt đã dùng = số đơn ĐÃ THANH TOÁN có áp mã này
    public function usedCount(): int
    {
        return $this->bookings()->where('payment_status', 'paid')->count();
    }

    // Số lượt đang bị chiếm = đơn đã thanh toán + đơn chưa thanh toán còn hạn giữ chỗ
    // (đơn hết hạn đã bị xóa bởi Booking::releaseExpired nên không còn tính)
    public function reservedCount(?int $exceptBookingId = null): int
    {
        return $this->bookings()
            ->whereNull('cancelled_at')
            ->when($exceptBookingId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->count();
    }

    // "10% (tối đa 50.000đ)" hoặc "30.000đ"
    public function getValueLabelAttribute(): string
    {
        if ($this->type === 'percent') {
            $s = $this->value.'%';

            return $this->max_discount ? $s.' (tối đa '.number_format($this->max_discount).'đ)' : $s;
        }

        return number_format($this->value).'đ';
    }

    // Số tiền giảm cho đơn có giá trị $amount (không bao giờ vượt quá $amount)
    public function discountFor(int $amount): int
    {
        $discount = $this->type === 'percent'
            ? (int) floor($amount * $this->value / 100)
            : (int) $this->value;

        if ($this->type === 'percent' && $this->max_discount) {
            $discount = min($discount, (int) $this->max_discount);
        }

        return max(0, min($discount, $amount));
    }

    // Trả về thông báo lỗi nếu mã KHÔNG dùng được, null nếu hợp lệ
    public function errorFor(User $user, int $amount, ?int $exceptBookingId = null): ?string
    {
        if (! $this->is_active) {
            return 'Mã khuyến mãi đang tạm tắt.';
        }
        if ($this->starts_at && today()->lt($this->starts_at)) {
            return 'Mã khuyến mãi chưa đến thời gian áp dụng.';
        }
        if ($this->ends_at && today()->gt($this->ends_at)) {
            return 'Mã khuyến mãi đã hết hạn.';
        }
        if ($this->min_order && $amount < $this->min_order) {
            return 'Đơn hàng cần tối thiểu '.number_format($this->min_order).'đ để dùng mã này.';
        }
        if ($this->usage_limit && $this->reservedCount($exceptBookingId) >= $this->usage_limit) {
            return 'Mã khuyến mãi đã hết lượt sử dụng.';
        }
        $usedByUser = $this->bookings()
            ->where('user_id', $user->id)
            ->whereNull('cancelled_at')
            ->when($exceptBookingId, fn ($q, $id) => $q->where('id', '!=', $id))
            ->exists();
        if ($usedByUser) {
            return 'Bạn đã dùng mã này cho một đơn khác (mỗi tài khoản dùng 1 lần).';
        }

        return null;
    }

    // [nhãn, class màu bootstrap] để hiện trạng thái ở trang admin
    public function status(): array
    {
        if (! $this->is_active) {
            return ['Tạm tắt', 'secondary'];
        }
        if ($this->starts_at && today()->lt($this->starts_at)) {
            return ['Chưa bắt đầu', 'info'];
        }
        if ($this->ends_at && today()->gt($this->ends_at)) {
            return ['Hết hạn', 'dark'];
        }
        $used = $this->used_count ?? $this->usedCount();
        if ($this->usage_limit && $used >= $this->usage_limit) {
            return ['Hết lượt', 'warning'];
        }

        return ['Đang hoạt động', 'success'];
    }
}
