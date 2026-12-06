<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class PromotionTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    public function test_valid_code_reduces_the_total(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime(), ['A1', 'A2']); // 180.000đ
        $promotion = $this->makePromotion();

        $this->actingAs($user)->post(route('bookings.promotion.apply', $booking), ['code' => ' cine10 '])
            ->assertRedirect(route('bookings.payment', $booking));

        $booking->refresh();
        $this->assertSame($promotion->id, $booking->promotion_id);
        $this->assertSame(18000, (int) $booking->discount_amount);
        $this->assertSame(162000, (int) $booking->total_price);
    }

    public function test_unknown_code_is_rejected(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime());

        $this->actingAs($user)->post(route('bookings.promotion.apply', $booking), ['code' => 'KHONGCO'])
            ->assertSessionHasErrors('code');
    }

    public function test_expired_code_is_rejected(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime());
        $this->makePromotion(['ends_at' => now()->subDay()]);

        $this->actingAs($user)->post(route('bookings.promotion.apply', $booking), ['code' => 'CINE10'])
            ->assertSessionHasErrors('code');
        $this->assertNull($booking->fresh()->promotion_id);
    }

    public function test_same_user_cannot_use_one_code_on_two_unpaid_bookings(): void
    {
        $user = User::factory()->create();
        $showtime = $this->makeShowtime();
        $first = $this->makeBooking($user, $showtime, ['A1']);
        $second = $this->makeBooking($user, $showtime, ['A2']);
        $this->makePromotion();

        $this->actingAs($user)->post(route('bookings.promotion.apply', $first), ['code' => 'CINE10'])
            ->assertSessionHasNoErrors();
        $this->actingAs($user)->post(route('bookings.promotion.apply', $second), ['code' => 'CINE10'])
            ->assertSessionHasErrors('code');

        $this->assertNull($second->fresh()->promotion_id);
    }

    public function test_user_can_reapply_the_same_code_to_the_same_booking(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime(), ['A1', 'A2']);
        $this->makePromotion();

        $this->actingAs($user)->post(route('bookings.promotion.apply', $booking), ['code' => 'CINE10']);
        $this->actingAs($user)->post(route('bookings.promotion.apply', $booking), ['code' => 'CINE10'])
            ->assertSessionHasNoErrors();

        $this->assertSame(162000, (int) $booking->fresh()->total_price); // không bị giảm 2 lần
    }

    public function test_usage_limit_counts_unpaid_bookings_that_hold_the_code(): void
    {
        $showtime = $this->makeShowtime();
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $aliceBooking = $this->makeBooking($alice, $showtime, ['A1']);
        $bobBooking = $this->makeBooking($bob, $showtime, ['A2']);
        $this->makePromotion(['usage_limit' => 1]);

        $this->actingAs($alice)->post(route('bookings.promotion.apply', $aliceBooking), ['code' => 'CINE10'])
            ->assertSessionHasNoErrors();
        $this->actingAs($bob)->post(route('bookings.promotion.apply', $bobBooking), ['code' => 'CINE10'])
            ->assertSessionHasErrors('code');
    }

    public function test_code_cannot_be_applied_to_someone_elses_booking(): void
    {
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime());
        $this->makePromotion();

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.promotion.apply', $booking), ['code' => 'CINE10'])
            ->assertForbidden();
    }

    public function test_expired_booking_cannot_have_its_promotion_removed(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime(), ['A1'], [
            'promotion_id' => $this->makePromotion()->id,
            'discount_amount' => 9000,
            'total_price' => 81000,
        ]);
        $booking->forceFill(['created_at' => now()->subMinutes(20)])->save();

        $this->actingAs($user)->delete(route('bookings.promotion.remove', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHasErrors('booking');

        $this->assertNotNull($booking->fresh()->cancelled_at);
        $this->assertSame(81000, (int) $booking->fresh()->total_price);
        $this->assertNull($booking->fresh()->seats()->first()->seat_claim_key);
    }
}
