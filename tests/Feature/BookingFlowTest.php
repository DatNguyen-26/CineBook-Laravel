<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_choosing_seats(): void
    {
        $showtime = $this->makeShowtime();

        $this->get(route('bookings.create', $showtime))->assertRedirect(route('login'));
    }

    public function test_user_can_book_seats(): void
    {
        $user = User::factory()->create();
        $showtime = $this->makeShowtime();

        $response = $this->actingAs($user)->post(route('bookings.store', $showtime), ['seats' => ['A1', 'A2']]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('bookings.payment', $booking));
        $this->assertSame(180000, (int) $booking->total_price);
        $this->assertSame('unpaid', $booking->payment_status);
        $this->assertCount(2, $booking->seats);
    }

    public function test_cannot_book_a_seat_that_is_already_taken(): void
    {
        $showtime = $this->makeShowtime();
        $this->makeBooking(User::factory()->create(), $showtime, ['A1']);

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $showtime), ['seats' => ['A1', 'A2']])
            ->assertSessionHasErrors('seats');

        $this->assertSame(1, Booking::count());
    }

    public function test_rejects_seat_code_outside_the_room_layout(): void
    {
        $showtime = $this->makeShowtime(); // phòng 5 hàng (A-E) x 8 ghế

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $showtime), ['seats' => ['Z99']])
            ->assertSessionHasErrors('seats.0');

        $this->assertSame(0, Booking::count());
    }

    public function test_rejects_more_than_eight_seats(): void
    {
        $showtime = $this->makeShowtime();
        $seats = ['A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'B1'];

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $showtime), ['seats' => $seats])
            ->assertSessionHasErrors('seats');
    }

    public function test_requires_at_least_one_seat(): void
    {
        $showtime = $this->makeShowtime();

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $showtime), [])
            ->assertSessionHasErrors('seats');
    }

    public function test_cannot_book_a_showtime_that_already_started(): void
    {
        $showtime = $this->makeShowtime(['start_time' => now()->subHour()]);

        $this->actingAs(User::factory()->create())
            ->post(route('bookings.store', $showtime), ['seats' => ['A1']])
            ->assertNotFound();
    }

    public function test_user_cannot_open_another_users_payment_page(): void
    {
        $owner = User::factory()->create();
        $booking = $this->makeBooking($owner, $this->makeShowtime());

        $this->actingAs(User::factory()->create())->get(route('bookings.payment', $booking))->assertForbidden();
        $this->actingAs($owner)->get(route('bookings.payment', $booking))->assertOk()->assertSee('Giữ chỗ đến');
    }

    public function test_user_can_choose_payment_method(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime());

        $this->actingAs($user)->post(route('bookings.pay', $booking), ['payment_method' => 'counter'])
            ->assertRedirect(route('bookings.payment', $booking));
        $this->assertSame('counter', $booking->fresh()->payment_method);

        $this->actingAs($user)->post(route('bookings.pay', $booking), ['payment_method' => 'bitcoin'])
            ->assertSessionHasErrors('payment_method');
    }

    public function test_user_can_cancel_unpaid_booking_but_not_a_paid_one(): void
    {
        $user = User::factory()->create();
        $showtime = $this->makeShowtime();
        $unpaid = $this->makeBooking($user, $showtime, ['A1']);
        $paid = $this->makeBooking($user, $showtime, ['B1'], ['payment_status' => 'paid']);

        $this->actingAs($user)->delete(route('bookings.destroy', $unpaid))->assertRedirect();
        $this->assertDatabaseHas('bookings', ['id' => $unpaid->id]);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $unpaid->id, 'seat_code' => 'A1', 'seat_claim_key' => null]);
        $this->assertNotNull($unpaid->fresh()->cancelled_at);

        $this->actingAs($user)->delete(route('bookings.destroy', $paid))->assertForbidden();
        $this->assertDatabaseHas('bookings', ['id' => $paid->id]);
    }
}
