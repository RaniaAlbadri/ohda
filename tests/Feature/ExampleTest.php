<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_landing_page(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('إعارة مجانية')
            ->assertSee(route('register'), false)
            ->assertSee(route('login'), false)
            ->assertSee(route('contact.store'), false);
    }

    public function test_member_sees_profile_link_instead_of_registration(): void
    {
        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertSee(route('profile.edit'), false)
            ->assertDontSee(route('register'), false);
    }
}
