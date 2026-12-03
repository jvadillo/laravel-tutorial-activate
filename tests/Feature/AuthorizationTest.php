<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * La «prueba de penetración casera» de la sesión 9, automatizada.
 */
class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    private User $intruder;

    private Activity $activity;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->create();
        $this->intruder = User::factory()->create();
        $this->activity = Activity::factory()->for($this->organizer, 'organizer')->create(['title' => 'Taller de Git']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'title' => 'Título cambiado',
            'description' => 'Una descripción con más de veinte caracteres.',
            'location' => 'Aula 101',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => '20',
            'category_id' => (string) Category::factory()->create()->id,
        ];
    }

    public function test_organizer_can_edit_and_sees_the_buttons(): void
    {
        $this->actingAs($this->organizer);

        $this->get(route('activities.edit', $this->activity))->assertOk();
        $this->get(route('activities.show', $this->activity))
            ->assertSee(route('activities.edit', $this->activity))
            ->assertSee('name="_method" value="DELETE"', false);
    }

    public function test_another_user_gets_403_on_edit_update_and_destroy(): void
    {
        $this->actingAs($this->intruder);

        $this->get(route('activities.edit', $this->activity))->assertForbidden();
        $this->put(route('activities.update', $this->activity), $this->validPayload())->assertForbidden();
        $this->delete(route('activities.destroy', $this->activity))->assertForbidden();

        $this->assertSame('Taller de Git', $this->activity->fresh()->title);
    }

    public function test_another_user_does_not_see_the_buttons(): void
    {
        $this->actingAs($this->intruder)
            ->get(route('activities.show', $this->activity))
            ->assertOk()
            ->assertDontSee(route('activities.edit', $this->activity))
            ->assertDontSee('name="_method" value="DELETE"', false);
    }

    public function test_admin_can_edit_and_delete_any_activity(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('activities.edit', $this->activity))->assertOk();
        $this->put(route('activities.update', $this->activity), $this->validPayload())
            ->assertRedirect(route('activities.show', $this->activity));
        $this->delete(route('activities.destroy', $this->activity))
            ->assertRedirect(route('activities.index'));

        $this->assertModelMissing($this->activity);
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $this->post(route('register'), [
            'name' => 'Listillo',
            'email' => 'listillo@activate.test',
            'password' => 'secreto123',
            'password_confirmation' => 'secreto123',
            'is_admin' => '1',
        ]);

        $this->assertFalse(User::where('email', 'listillo@activate.test')->sole()->is_admin);
    }

    public function test_admin_area_requires_login_and_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($this->organizer);
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.categories.index'))->assertForbidden();
        $this->get(route('admin.contact-messages.index'))->assertForbidden();

        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_link_is_only_shown_to_admins(): void
    {
        $this->actingAs($this->organizer)
            ->get(route('home'))
            ->assertDontSee(route('admin.dashboard'));

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertSee(route('admin.dashboard'));
    }
}
