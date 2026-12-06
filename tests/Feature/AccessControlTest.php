<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsCinemaData;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use BuildsCinemaData, RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get(route('admin.genres.index'))->assertRedirect(route('login'));
    }

    public function test_normal_user_cannot_open_admin_area(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get(route('admin.movies.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.genres.store'), ['name' => 'Hài'])->assertForbidden();
    }

    public function test_admin_can_open_admin_area(): void
    {
        $this->actingAs($this->makeAdmin())->get(route('admin.genres.index'))->assertOk();
    }

    public function test_guest_must_login_to_view_my_bookings(): void
    {
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
    }
}
