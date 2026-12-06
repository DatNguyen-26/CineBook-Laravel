<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class BookingPaymentConfirmationTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    public function test_admin_confirms_an_unexpired_booking_and_records_payment_once(): void
    {
        $admin = $this->makeAdmin();
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime(), ['A1', 'A2'], [
            'payment_method' => 'transfer',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.bookings.confirm', $booking))
            ->assertRedirect()
            ->assertSessionHas('success', 'Đã xác nhận thanh toán đơn #'.$booking->id.'.');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'payment_status' => 'paid',
            'payment_method' => 'transfer',
        ]);
        $this->assertNotNull($booking->fresh()->paid_at);
        $this->assertDatabaseHas('booking_payment_events', [
            'booking_id' => $booking->id,
            'performed_by' => $admin->id,
            'event_type' => 'confirmed',
            'amount' => $booking->total_price,
            'payment_method' => 'transfer',
        ]);
        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_code' => 'A1',
            'seat_claim_key' => 1,
        ]);
    }

    public function test_admin_cannot_confirm_expired_booking_and_its_seats_are_released(): void
    {
        $admin = $this->makeAdmin();
        $promotion = $this->makePromotion(['usage_limit' => 1]);
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime(), ['A1'], [
            'payment_method' => 'transfer',
        ]);
        $booking->forceFill(['created_at' => now()->subMinutes(90)])->save();
        $booking->forceFill(['promotion_id' => $promotion->id, 'discount_amount' => 9000])->save();

        $this->actingAs($admin)
            ->post(route('admin.bookings.confirm', $booking))
            ->assertRedirect()
            ->assertSessionHasErrors([
                'booking' => 'Đơn đã hết hạn giữ ghế và đã bị hủy; ghế được giải phóng, không thể xác nhận thanh toán.',
            ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'payment_status' => 'unpaid',
        ]);
        $this->assertNotNull($booking->fresh()->cancelled_at);
        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_code' => 'A1',
            'seat_claim_key' => null,
        ]);
        $this->assertDatabaseMissing('booking_payment_events', [
            'booking_id' => $booking->id,
            'event_type' => 'confirmed',
        ]);
        $this->assertSame(0, $promotion->fresh()->usedCount());
        $this->assertSame(0, $promotion->fresh()->reservedCount());
    }

    public function test_admin_cannot_confirm_a_booking_twice_or_release_its_seats(): void
    {
        $admin = $this->makeAdmin();
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime());
        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))->assertRedirect();
        $paidAt = $booking->fresh()->paid_at;

        $this->actingAs($admin)
            ->post(route('admin.bookings.confirm', $booking))
            ->assertRedirect()
            ->assertSessionHasErrors([
                'booking' => 'Đơn này đã được xác nhận thanh toán trước đó.',
            ]);

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'payment_status' => 'paid']);
        $this->assertSame($paidAt->toDateTimeString(), $booking->fresh()->paid_at->toDateTimeString());
        $this->assertDatabaseHas('booking_seats', [
            'booking_id' => $booking->id,
            'seat_code' => 'A1',
            'seat_claim_key' => 1,
        ]);
        $this->assertSame(1, $booking->paymentEvents()->where('event_type', 'confirmed')->count());
    }

    public function test_confirming_booking_moves_promotion_usage_from_reserved_to_used(): void
    {
        $admin = $this->makeAdmin();
        $promotion = $this->makePromotion(['usage_limit' => 2]);
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime());
        $booking->forceFill(['promotion_id' => $promotion->id, 'discount_amount' => 9000])->save();

        $this->assertSame(0, $promotion->usedCount());
        $this->assertSame(1, $promotion->reservedCount());

        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))->assertRedirect();

        $this->assertSame(1, $promotion->fresh()->usedCount());
        $this->assertSame(1, $promotion->fresh()->reservedCount());
        $this->assertDatabaseHas('booking_payment_events', [
            'booking_id' => $booking->id,
            'event_type' => 'confirmed',
            'amount' => $booking->total_price,
        ]);
    }
}
