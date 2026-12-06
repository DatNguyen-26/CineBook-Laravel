<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class BackLinkTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    // Đúng như markup trong resources/views/partials/back-link.blade.php
    private function backAnchor(string $url, int $strict): string
    {
        return '<a href="'.$url.'" class="btn btn-sm btn-outline-secondary mb-3" data-back-link data-strict="'.$strict.'">';
    }

    public function test_home_page_has_no_back_button(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('data-back-link data-strict=', false);
    }

    public function test_movie_page_goes_back_to_home_by_default(): void
    {
        $showtime = $this->makeShowtime();

        $this->get(route('movies.show', $showtime->movie_id))
            ->assertOk()
            ->assertSee($this->backAnchor(route('home'), 0), false);
    }

    public function test_external_referrer_does_not_change_the_local_fallback_destination(): void
    {
        $showtime = $this->makeShowtime();

        $this->withHeader('Referer', 'https://untrusted.example/redirect')
            ->get(route('movies.show', $showtime->movie_id))
            ->assertOk()
            ->assertSee($this->backAnchor(route('home'), 0), false)
            ->assertDontSee('https://untrusted.example/redirect', false);
    }

    public function test_seat_page_falls_back_to_its_movie(): void
    {
        $showtime = $this->makeShowtime();

        $this->actingAs(User::factory()->create())
            ->get(route('bookings.create', $showtime))
            ->assertOk()
            ->assertSee($this->backAnchor(route('movies.show', $showtime->movie_id), 0), false);
    }

    public function test_payment_page_always_goes_back_to_my_bookings(): void
    {
        $user = User::factory()->create();
        $booking = $this->makeBooking($user, $this->makeShowtime());

        $this->actingAs($user)->get(route('bookings.payment', $booking))
            ->assertOk()
            ->assertSee($this->backAnchor(route('bookings.index'), 1), false);
    }

    public function test_admin_form_goes_back_to_its_list(): void
    {
        $this->actingAs($this->makeAdmin())->get(route('admin.genres.create'))
            ->assertOk()
            ->assertSee($this->backAnchor(route('admin.genres.index'), 1), false);
    }
}
