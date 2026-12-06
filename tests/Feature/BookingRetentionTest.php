<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class BookingRetentionTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    public function test_cancelled_seat_can_be_booked_again_while_its_history_remains(): void
    {
        $owner = User::factory()->create();
        $showtime = $this->makeShowtime();
        $cancelled = $this->makeBooking($owner, $showtime, ['A1']);

        $this->actingAs($owner)->delete(route('bookings.destroy', $cancelled))->assertRedirect();

        $newOwner = User::factory()->create();
        $this->actingAs($newOwner)->post(route('bookings.store', $showtime), ['seats' => ['A1']])->assertRedirect();

        $this->assertDatabaseHas('bookings', ['id' => $cancelled->id, 'cancelled_at' => $cancelled->fresh()->cancelled_at]);
        $this->assertDatabaseHas('booking_seats', ['booking_id' => $cancelled->id, 'seat_code' => 'A1', 'seat_claim_key' => null]);
        $this->assertDatabaseHas('booking_seats', ['seat_code' => 'A1', 'seat_claim_key' => 1]);
        $this->assertSame(2, Booking::where('showtime_id', $showtime->id)->count());
    }

    public function test_ticket_history_uses_booking_snapshots_after_showtime_changes(): void
    {
        $user = User::factory()->create();
        $showtime = $this->makeShowtime();
        $booking = $this->makeBooking($user, $showtime, ['A1']);
        $originalTitle = $booking->movie_title_snapshot;
        $originalStart = $booking->showtime_start_snapshot->format('d/m/Y H:i');
        $originalPrice = $booking->ticket_price_snapshot;

        $showtime->update(['start_time' => now()->addDays(5), 'price' => 120000]);

        $this->actingAs($user)->get(route('bookings.payment', $booking))
            ->assertOk()
            ->assertSee($originalTitle)
            ->assertSee($originalStart)
            ->assertSee(number_format($originalPrice));
    }

    public function test_admin_cannot_cancel_paid_booking_and_revoke_keeps_payment_audit(): void
    {
        $admin = $this->makeAdmin();
        $booking = $this->makeBooking(User::factory()->create(), $this->makeShowtime());

        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))->assertRedirect();
        $this->assertSame('paid', $booking->fresh()->payment_status);
        $this->assertDatabaseHas('booking_payment_events', ['booking_id' => $booking->id, 'event_type' => 'confirmed']);

        $this->delete(route('admin.bookings.destroy', $booking))->assertForbidden();
        $this->post(route('admin.bookings.revoke', $booking))->assertRedirect();

        $this->assertDatabaseHas('booking_payment_events', ['booking_id' => $booking->id, 'event_type' => 'confirmed']);
        $this->assertDatabaseHas('booking_payment_events', ['booking_id' => $booking->id, 'event_type' => 'revoked']);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'payment_status' => 'unpaid']);
    }

    public function test_showtime_with_booking_history_cannot_be_deleted(): void
    {
        $admin = $this->makeAdmin();
        $showtime = $this->makeShowtime();
        $booking = $this->makeBooking(User::factory()->create(), $showtime, ['A1']);

        $this->actingAs($admin)->delete(route('admin.showtimes.destroy', $showtime))
            ->assertRedirect()
            ->assertSessionHasErrors('showtime');

        $this->assertDatabaseHas('showtimes', ['id' => $showtime->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
    }

    public function test_database_restricts_deleting_a_showtime_referenced_by_a_booking(): void
    {
        $showtime = $this->makeShowtime();
        $this->makeBooking(User::factory()->create(), $showtime);

        try {
            $showtime->delete();
            $this->fail('Expected the showtime foreign key to restrict deletion.');
        } catch (QueryException) {
            $this->assertDatabaseHas('showtimes', ['id' => $showtime->id]);
        }
    }

    public function test_database_restricts_deleting_room_and_cinema_used_by_ticket_history(): void
    {
        $showtime = $this->makeShowtime();
        $this->makeBooking(User::factory()->create(), $showtime);
        $room = $showtime->room;
        $cinema = $room->cinema;

        try {
            $room->delete();
            $this->fail('Expected the showtime foreign key to restrict room deletion.');
        } catch (QueryException) {
            $this->assertDatabaseHas('rooms', ['id' => $room->id]);
        }

        try {
            $cinema->delete();
            $this->fail('Expected the room foreign key to restrict cinema deletion.');
        } catch (QueryException) {
            $this->assertDatabaseHas('cinemas', ['id' => $cinema->id]);
        }
    }

    public function test_database_restricts_deleting_movie_used_by_ticket_history(): void
    {
        $showtime = $this->makeShowtime();
        $movie = $showtime->movie;
        $this->makeBooking(User::factory()->create(), $showtime);

        try {
            $movie->forceDelete();
            $this->fail('Expected the showtime and booking foreign keys to restrict movie deletion.');
        } catch (QueryException) {
            $this->assertDatabaseHas('movies', ['id' => $movie->id]);
        }
    }

    public function test_customer_changes_do_not_rewrite_booking_identity_snapshot(): void
    {
        $customer = User::factory()->create();
        $booking = $this->makeBooking($customer, $this->makeShowtime());

        $customer->update(['name' => 'Updated Identity', 'email' => 'changed@example.com']);

        $this->actingAs($this->makeAdmin())->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->customer_name_snapshot)
            ->assertSee($booking->customer_email_snapshot)
            ->assertDontSee('Updated Identity');
    }

    public function test_soft_deleting_customer_preserves_booking_and_review_history(): void
    {
        $admin = $this->makeAdmin();
        $customer = User::factory()->create();
        $booking = $this->makeBooking($customer, $this->makeShowtime());
        $review = Review::create([
            'user_id' => $customer->id,
            'movie_id' => $booking->showtime->movie_id,
            'rating' => 5,
            'comment' => 'Review retained with account history.',
        ]);

        $this->actingAs($admin)->delete(route('admin.customers.destroy', $customer))->assertRedirect();

        $this->assertSoftDeleted('users', ['id' => $customer->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'user_id' => $customer->id]);
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'user_id' => $customer->id]);
        $this->assertSame($customer->id, $booking->fresh()->user->id);
    }

    public function test_database_restricts_hard_deleting_a_user_with_booking_history(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime());

        try {
            $user->forceDelete();
            $this->fail('Expected the booking foreign key to restrict hard deletion.');
        } catch (QueryException) {
            $this->assertDatabaseHas('users', ['id' => $user->id]);
            $this->assertDatabaseHas('bookings', ['id' => $booking->id]);
        }
    }
}
