<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->put(route('profile.update'), [])->assertRedirect(route('login'));
    }

    public function test_profile_form_is_prefilled(): void
    {
        $user = User::factory()->create(['name' => 'Ana', 'email' => 'ana@activate.test']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('value="Ana"', false)
            ->assertSee('value="ana@activate.test"', false);
    }

    public function test_name_and_email_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.update'), ['name' => 'Ane', 'email' => 'ane@activate.test'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Perfil actualizado.');

        $user->refresh();
        $this->assertSame('Ane', $user->name);
        $this->assertSame('ane@activate.test', $user->email);
    }

    public function test_keeping_the_same_email_is_not_an_error(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), ['name' => 'Otro nombre', 'email' => $user->email])
            ->assertSessionHasNoErrors();
    }

    public function test_email_of_another_user_is_rejected(): void
    {
        $other = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.update'), ['name' => 'Ana', 'email' => $other->email])
            ->assertSessionHasErrors('email');
    }

    public function test_password_can_be_changed_with_the_current_one(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'password',
                'password' => 'nueva-clave-123',
                'password_confirmation' => 'nueva-clave-123',
            ])->assertRedirect(route('profile.edit'));

        $this->assertTrue(Hash::check('nueva-clave-123', $user->fresh()->password));
    }

    public function test_password_is_not_changed_with_a_wrong_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.password.update'), [
                'current_password' => 'incorrecta',
                'password' => 'nueva-clave-123',
                'password_confirmation' => 'nueva-clave-123',
            ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
