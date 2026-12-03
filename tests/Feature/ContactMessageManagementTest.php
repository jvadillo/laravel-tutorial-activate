<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Desde la sesión 9, los mensajes están en /admin: solo para la administración
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_index_lists_messages_newest_first_with_the_unread_count(): void
    {
        ContactMessage::factory()->create(['name' => 'Antiguo', 'created_at' => now()->subDays(2)]);
        ContactMessage::factory()->create(['name' => 'Reciente', 'created_at' => now()]);
        ContactMessage::factory()->read()->create(['name' => 'Leído', 'created_at' => now()->subDay()]);

        $this->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Tienes <strong>2</strong> mensajes sin leer', false)
            ->assertSeeInOrder(['Reciente', 'Leído', 'Antiguo']);
    }

    public function test_index_can_show_only_unread_messages(): void
    {
        ContactMessage::factory()->create(['name' => 'Pendiente']);
        ContactMessage::factory()->read()->create(['name' => 'Archivado']);

        $this->get(route('admin.contact-messages.index', ['unread' => 1]))
            ->assertSee('Pendiente')
            ->assertDontSee('Archivado');
    }

    public function test_show_displays_the_message(): void
    {
        $message = ContactMessage::factory()->create(['message' => 'Propongo un taller de fotografía.']);

        $this->get(route('admin.contact-messages.show', $message))
            ->assertOk()
            ->assertSee('Propongo un taller de fotografía.')
            ->assertSee('Marcar como leído');
    }

    public function test_patch_toggles_the_read_state(): void
    {
        $message = ContactMessage::factory()->create();

        $this->patch(route('admin.contact-messages.update', $message))
            ->assertSessionHas('success');
        $this->assertNotNull($message->fresh()->read_at);

        $this->patch(route('admin.contact-messages.update', $message));
        $this->assertNull($message->fresh()->read_at);
    }

    public function test_message_is_deleted(): void
    {
        $message = ContactMessage::factory()->create();

        $this->delete(route('admin.contact-messages.destroy', $message))
            ->assertRedirect(route('admin.contact-messages.index'));

        $this->assertModelMissing($message);
    }

    public function test_only_four_actions_are_registered(): void
    {
        $this->get('/admin/contact-messages/create')->assertNotFound();
        $this->post('/admin/contact-messages', [])->assertMethodNotAllowed();
    }
}
