<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityFormTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->category = Category::factory()->create(['name' => 'Tecnología']);

        // Desde la sesión 8, crear actividades exige haber iniciado sesión
        $this->actingAs($this->user);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Taller de Git',
            'description' => 'Aprende a usar ramas, commits y pull requests.',
            'location' => 'Aula 101',
            'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'capacity' => '20',
            'category_id' => (string) $this->category->id,
        ], $overrides);
    }

    public function test_create_form_is_not_captured_by_the_show_route(): void
    {
        $this->get(route('activities.create'))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('Tecnología');
    }

    public function test_valid_activity_is_stored_for_the_authenticated_user_and_redirects_with_flash(): void
    {
        $response = $this->post(route('activities.store'), $this->validPayload());

        $activity = Activity::sole();
        $response->assertRedirect(route('activities.show', $activity))
            ->assertSessionHas('success');

        $this->assertSame($this->user->id, $activity->user_id);

        $this->get(route('activities.show', $activity))->assertSee('Actividad publicada.');
    }

    public function test_empty_form_returns_errors_instead_of_a_sql_error(): void
    {
        $this->from(route('activities.create'))
            ->post(route('activities.store'), [])
            ->assertRedirect(route('activities.create'))
            ->assertSessionHasErrors(['title', 'description', 'location', 'starts_at', 'capacity', 'category_id']);

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_validation_messages_are_in_spanish(): void
    {
        $this->post(route('activities.store'), $this->validPayload(['title' => '']))
            ->assertSessionHasErrors(['title' => 'El campo título es obligatorio.']);
    }

    public function test_past_date_uses_the_custom_message(): void
    {
        $this->post(route('activities.store'), $this->validPayload([
            'starts_at' => '1990-01-01T10:00',
        ]))->assertSessionHasErrors([
            'starts_at' => 'La actividad tiene que programarse en el futuro.',
        ]);
    }

    public function test_invalid_capacity_and_unknown_category_are_rejected(): void
    {
        $this->post(route('activities.store'), $this->validPayload([
            'capacity' => '-5',
            'category_id' => '999',
        ]))->assertSessionHasErrors(['capacity', 'category_id']);

        $this->assertDatabaseCount('activities', 0);
    }

    public function test_injected_user_id_is_ignored(): void
    {
        $otherUser = User::factory()->create();

        $this->post(route('activities.store'), $this->validPayload([
            'user_id' => $otherUser->id,
        ]));

        $this->assertSame($this->user->id, Activity::sole()->user_id);
    }

    public function test_old_input_is_kept_after_a_failed_validation(): void
    {
        $this->from(route('activities.create'))
            ->followingRedirects()
            ->post(route('activities.store'), $this->validPayload(['title' => 'Git']))
            ->assertSee('value="Git"', false)
            ->assertSee('aria-invalid="true"', false);
    }
}
