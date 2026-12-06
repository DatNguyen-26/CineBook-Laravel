<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPaymentEvent extends Model
{
    protected $fillable = ['booking_id', 'performed_by', 'event_type', 'amount', 'payment_method', 'recorded_at'];

    protected $casts = ['recorded_at' => 'datetime'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}
