<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityCrudTest extends TestCase
{
    use RefreshDatabase;

    private Activity $activity;

    private Category $otherCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->activity = Activity::factory()->create(['title' => 'Taller de Git']);
        $this->otherCategory = Category::factory()->create(['name' => 'Charla']);

        $this->actingAs($this->activity->organizer);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title' => 'Taller de Git avanzado',
            'description' => 'Rebase interactivo, cherry-pick y bisect.',
            'location' => 'Laboratorio 2',
            'starts_at' => now()->addMonth()->format('Y-m-d\TH:i'),
            'capacity' => '15',
            'category_id' => (string) $this->otherCategory->id,
        ], $overrides);
    }

    public function test_edit_form_is_prefilled_with_the_activity(): void
    {
        $this->get(route('activities.edit', $this->activity))
            ->assertOk()
            ->assertSee('value="Taller de Git"', false)
            ->assertSee('value="'.$this->activity->starts_at->format('Y-m-d\TH:i').'"', false)
            ->assertSee('name="_method" value="PUT"', false)
            ->assertSee('value="'.$this->activity->category_id.'" selected', false);
    }

    public function test_create_form_still_works_with_an_empty_activity(): void
    {
        $this->get(route('activities.create'))
            ->assertOk()
            ->assertDontSee('name="_method"', false);
    }

    public function test_activity_is_updated_and_redirects_with_flash(): void
    {
        $this->put(route('activities.update', $this->activity), $this->validPayload())
            ->assertRedirect(route('activities.show', $this->activity))
            ->assertSessionHas('success', 'Actividad actualizada.');

        $this->activity->refresh();
        $this->assertSame('Taller de Git avanzado', $this->activity->title);
        $this->assertSame($this->otherCategory->id, $this->activity->category_id);
    }

    public function test_update_uses_the_same_validation_rules_and_keeps_old_input(): void
    {
        $this->from(route('activities.edit', $this->activity))
            ->followingRedirects()
            ->put(route('activities.update', $this->activity), $this->validPayload(['title' => 'Git']))
            ->assertSee('value="Git"', false)
            ->assertSee('aria-invalid="true"', false);

        $this->assertSame('Taller de Git', $this->activity->fresh()->title);
    }

    public function test_update_cannot_change_the_organizer(): void
    {
        $intruder = User::factory()->create();

        $this->put(route('activities.update', $this->activity), $this->validPayload(['user_id' => $intruder->id]));

        $this->assertNotSame($intruder->id, $this->activity->fresh()->user_id);
    }

    public function test_activity_is_deleted_together_with_its_registrations(): void
    {
        $this->activity->attendees()->attach(User::factory(2)->create());

        $this->delete(route('activities.destroy', $this->activity))
            ->assertRedirect(route('activities.index'))
            ->assertSessionHas('success', 'Actividad eliminada.');

        $this->assertModelMissing($this->activity);
        $this->assertDatabaseCount('activity_user', 0);
    }

    public function test_an_activity_cannot_be_deleted_with_a_get_request(): void
    {
        $this->get('/activities/'.$this->activity->id.'/delete')->assertNotFound();

        $this->assertModelExists($this->activity);
    }

    public function test_detail_page_shows_edit_link_and_delete_form(): void
    {
        $this->get(route('activities.show', $this->activity))
            ->assertOk()
            ->assertSee(route('activities.edit', $this->activity))
            ->assertSee('name="_method" value="DELETE"', false);
    }
}
