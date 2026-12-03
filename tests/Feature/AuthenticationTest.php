<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_form_is_shown_to_guests(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_a_user_can_register_and_is_logged_in_with_a_hashed_password(): void
    {
        $this->post(route('register'), [
            'name' => 'Ana',
            'email' => 'ana@activate.test',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
        ])->assertRedirect(route('activities.index'))
            ->assertSessionHas('success', '¡Te damos la bienvenida, Ana!');

        $user = User::sole();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('secreto123', $user->password);
        $this->assertTrue(Hash::check('secreto123', $user->password));
    }

    public function test_registration_validates_unique_email_and_confirmation(): void
    {
        User::factory()->create(['email' => 'ana@activate.test']);

        $this->post(route('register'), [
            'name' => 'Ana',
            'email' => 'ana@activate.test',
            'password' => 'secreto123',
            'password_confirmation' => 'otra-cosa',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_a_user_can_log_in(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('activities.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_shows_a_generic_error_and_keeps_only_the_email(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => $user->email,
                'password' => 'incorrecta',
            ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'El email o la contraseña no son correctos.'])
            ->assertSessionHasInput('email', $user->email)
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
    }

    public function test_remember_me_sets_the_remember_token(): void
    {
        $user = User::factory()->create(['remember_token' => null]);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => '1',
        ]);

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_after_login_the_user_goes_back_to_the_intended_page(): void
    {
        $user = User::factory()->create();

        $this->get(route('activities.create'))->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('activities.create'));
    }

    public function test_a_user_can_log_out_only_with_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/logout')->assertMethodNotAllowed();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_logged_in_users_cannot_see_login_or_register(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_guests_can_read_activities_but_not_modify_them(): void
    {
        $activity = Activity::factory()->create();

        $this->get(route('activities.index'))->assertOk();
        $this->get(route('activities.show', $activity))->assertOk();

        $this->get(route('activities.create'))->assertRedirect(route('login'));
        $this->post(route('activities.store'), [])->assertRedirect(route('login'));
        $this->get(route('activities.edit', $activity))->assertRedirect(route('login'));
        $this->put(route('activities.update', $activity), [])->assertRedirect(route('login'));
        $this->delete(route('activities.destroy', $activity))->assertRedirect(route('login'));

        $this->assertModelExists($activity);
    }

    public function test_navigation_depends_on_the_session_state(): void
    {
        $this->get(route('home'))
            ->assertSee('Crear cuenta')
            ->assertDontSee('Salir');

        $this->actingAs(User::factory()->create(['name' => 'Ana Etxeberria']))
            ->get(route('home'))
            ->assertSee('Ana Etxeberria')
            ->assertSee('Salir')
            ->assertDontSee('Crear cuenta');
    }
}
