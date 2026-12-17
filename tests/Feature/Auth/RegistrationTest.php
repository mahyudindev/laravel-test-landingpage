<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('Email')
            ->assertSee('Password')
            ->assertSee('Ulangi Password')
            ->assertDontSee('name="name"', false);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'email' => 'budi.santoso@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi.santoso@example.com',
            'name' => 'Budi Santoso',
        ]);

        $this->get(route('dashboard'))->assertOk();
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $response = $this->post(route('register.store'), [
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'berbeda123',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'terdaftar@example.com']);

        $response = $this->post(route('register.store'), [
            'email' => 'terdaftar@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
