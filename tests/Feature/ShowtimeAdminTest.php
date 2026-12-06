<?php

namespace Tests\Feature;

use App\Models\Showtime;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class ShowtimeAdminTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    private function payload(Showtime $base, array $override = []): array
    {
        return $override + [
            'movie_id' => $base->movie_id,
            'room_id' => $base->room_id,
            'start_time' => now()->addDays(5)->setTime(14, 0)->format('Y-m-d\TH:i'),
            'price' => 90000,
        ];
    }

    public function test_admin_can_create_a_showtime(): void
    {
        $existing = $this->makeShowtime(); // 2 ngày nữa, 10:00

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.showtimes.store'), $this->payload($existing))
            ->assertRedirect(route('admin.showtimes.index'));

        $this->assertSame(2, Showtime::count());
    }

    public function test_cannot_create_a_showtime_in_the_past(): void
    {
        $existing = $this->makeShowtime();

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.showtimes.store'), $this->payload($existing, [
                'start_time' => now()->subDay()->format('Y-m-d\TH:i'),
            ]))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, Showtime::count());
    }

    public function test_cannot_create_a_showtime_for_a_soft_deleted_movie(): void
    {
        $existing = $this->makeShowtime();
        $movie = $existing->movie;
        $movie->delete();

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.showtimes.store'), $this->payload($existing))
            ->assertSessionHasErrors('movie_id');

        $this->assertSame(1, Showtime::count());
    }

    public function test_cannot_overlap_another_showtime_in_the_same_room(): void
    {
        $existing = $this->makeShowtime(); // phim 100 phút bắt đầu 10:00

        $this->actingAs($this->makeAdmin())
            ->post(route('admin.showtimes.store'), $this->payload($existing, [
                'start_time' => $existing->start_time->copy()->addMinutes(30)->format('Y-m-d\TH:i'),
            ]))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, Showtime::count());
    }

    public function test_can_edit_price_of_a_showtime_that_already_started(): void
    {
        $past = $this->makeShowtime(['start_time' => now()->subHour()]);

        $this->actingAs($this->makeAdmin())
            ->put(route('admin.showtimes.update', $past), $this->payload($past, [
                'start_time' => $past->start_time->format('Y-m-d\TH:i'),
                'price' => 120000,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame(120000, (int) $past->fresh()->price);
    }
}
