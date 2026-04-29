<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndCitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_cities(): void
    {
        $response = $this->get('/cities');

        $response->assertRedirect(route('login'));
    }

    public function test_user_is_redirected_to_intended_page_after_login(): void
    {
        City::query()->create(['name' => 'Brussels']);
        $user = User::factory()->create([
            'email' => 'learner@example.com',
            'password' => 'password',
        ]);

        $this->get('/cities');

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/cities');
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_view_the_cities_page(): void
    {
        City::query()->create(['name' => 'Ghent']);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/cities');

        $response->assertOk();
        $response->assertSee('Ghent');
    }
}