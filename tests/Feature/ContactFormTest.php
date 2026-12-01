<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ane Etxeberria',
            'email' => 'ane@example.com',
            'subject' => 'propuesta',
            'message' => 'Me gustaría proponer un taller de fotografía.',
            'privacy' => '1',
        ], $overrides);
    }

    public function test_contact_form_is_shown(): void
    {
        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="privacy"', false);
    }

    public function test_valid_message_is_stored_without_privacy_and_redirects(): void
    {
        $this->post(route('contact.store'), $this->validPayload())
            ->assertRedirect(route('contact.create'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'ane@example.com',
            'subject' => 'propuesta',
        ]);
        $this->assertArrayNotHasKey('privacy', ContactMessage::sole()->getAttributes());
    }

    public function test_unknown_subject_is_rejected(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['subject' => 'hackeo']))
            ->assertSessionHasErrors('subject');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_privacy_must_be_accepted(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['privacy' => null]))
            ->assertSessionHasErrors(['privacy' => 'Debes aceptar la política de privacidad.']);
    }

    public function test_message_length_is_validated(): void
    {
        $this->post(route('contact.store'), $this->validPayload(['message' => 'Corto']))
            ->assertSessionHasErrors('message');

        $this->post(route('contact.store'), $this->validPayload(['message' => str_repeat('a', 2001)]))
            ->assertSessionHasErrors('message');
    }

    public function test_old_input_is_kept_including_the_select(): void
    {
        $this->from(route('contact.create'))
            ->followingRedirects()
            ->post(route('contact.store'), $this->validPayload(['email' => 'no-es-un-email']))
            ->assertSee('value="no-es-un-email"', false)
            ->assertSee('value="propuesta" selected', false);
    }
}
