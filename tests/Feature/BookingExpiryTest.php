<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class BookingExpiryTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'cinema.hold_minutes' => 15,
            'cinema.transfer_hold_minutes' => 60,
            'cinema.counter_deadline_minutes' => 30,
        ]);
    }

    private function age(Booking $booking, int $minutes): Booking
    {
        $booking->forceFill(['created_at' => now()->subMinutes($minutes)])->save();

        return $booking->fresh();
    }

    public function test_booking_without_payment_method_is_released_after_hold_time(): void
    {
        $booking = $this->age($this->makeBooking(User::factory()->create(), $this->makeShowtime(), ['A1']), 20);

        $this->assertSame(1, Booking::releaseExpired());
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $booking->id, 'seat_code' => 'A1', 'seat_claim_key' => null]);
        $this->assertNotNull($booking->fresh()->cancelled_at);
    }

    public function test_fresh_booking_is_kept(): void
    {
        $booking = $this->age($this->makeBooking(User::factory()->create(), $this->makeShowtime()), 5);

        $this->assertSame(0, Booking::releaseExpired());
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_paid_booking_is_never_released(): void
    {
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime(), ['A1'], ['payment_status' => 'paid']);
        $this->age($booking, 600);

        $this->assertSame(0, Booking::releaseExpired());
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_transfer_booking_gets_the_longer_hold_time(): void
    {
        $showtime = $this->makeShowtime();
        $user = User::factory()->create();
        $young = $this->age($this->makeBooking($user, $showtime, ['A1'], ['payment_method' => 'transfer']), 30);
        $old = $this->age($this->makeBooking($user, $showtime, ['A2'], ['payment_method' => 'transfer']), 90);

        $this->assertSame(1, Booking::releaseExpired());
        $this->assertDatabaseHas('bookings', ['id' => $young->id]);
        $this->assertDatabaseHas('bookings', ['id' => $old->id]);
        $this->assertNotNull($old->fresh()->cancelled_at);
    }

    public function test_counter_booking_is_held_until_the_counter_deadline(): void
    {
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime(), ['A1'], ['payment_method' => 'counter']);
        $this->age($booking, 180); // đã 3 giờ, suất chiếu còn 2 ngày nữa

        $this->assertSame(0, Booking::releaseExpired());
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_opening_the_seat_page_frees_seats_of_expired_bookings(): void
    {
        $showtime = $this->makeShowtime();
        $booking = $this->age($this->makeBooking(User::factory()->create(), $showtime, ['A1']), 20);

        $this->actingAs(User::factory()->create())->get(route('bookings.create', $showtime))->assertOk();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
        $this->assertNotNull($booking->fresh()->cancelled_at);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $booking->id]);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $booking->id, 'seat_claim_key' => null]);
    }

    public function test_expired_booking_cannot_be_paid_and_is_cancelled(): void
    {
        $user = User::factory()->create();
        $booking = $this->age($this->makeBooking($user, $this->makeShowtime()), 20);

        $this->actingAs($user)->get(route('bookings.payment', $booking))
            ->assertRedirect(route('bookings.index'))
            ->assertSessionHasErrors('booking');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
        $this->assertNotNull($booking->fresh()->cancelled_at);
    }

    public function test_artisan_command_releases_expired_bookings(): void
    {
        $booking = $this->age($this->makeBooking(User::factory()->create(), $this->makeShowtime()), 20);

        $this->artisan('bookings:release-expired')->assertSuccessful();

        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
        $this->assertNotNull($booking->fresh()->cancelled_at);
    }
}
