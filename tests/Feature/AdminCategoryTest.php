<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_index_lists_categories_with_their_activity_count(): void
    {
        $category = Category::factory()->create(['name' => 'Taller']);
        Activity::factory(3)->for($category)->create();

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Taller')
            ->assertSee('<td>3</td>', false);
    }

    public function test_a_category_is_created_with_a_generated_slug(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Robótica', 'description' => ''])
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', ['name' => 'Robótica', 'slug' => 'robotica']);
    }

    public function test_name_is_required_unique_and_short(): void
    {
        Category::factory()->create(['name' => 'Taller']);

        $this->post(route('admin.categories.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->post(route('admin.categories.store'), ['name' => 'Taller'])->assertSessionHasErrors('name');
        $this->post(route('admin.categories.store'), ['name' => str_repeat('a', 51)])->assertSessionHasErrors('name');
        $this->post(route('admin.categories.store'), [
            'name' => 'Válida',
            'description' => str_repeat('a', 501),
        ])->assertSessionHasErrors('description');
    }

    public function test_editing_without_changing_the_name_is_not_an_error(): void
    {
        $category = Category::factory()->create(['name' => 'Taller']);

        $this->put(route('admin.categories.update', $category), [
            'name' => 'Taller',
            'description' => 'Actividades prácticas.',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('Actividades prácticas.', $category->fresh()->description);
    }

    public function test_renaming_regenerates_the_slug(): void
    {
        $category = Category::factory()->create(['name' => 'Charla', 'slug' => 'charla']);

        $this->put(route('admin.categories.update', $category), ['name' => 'Charla técnica']);

        $this->assertSame('charla-tecnica', $category->fresh()->slug);
    }

    public function test_an_empty_category_can_be_deleted(): void
    {
        $category = Category::factory()->create();

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertModelMissing($category);
    }

    public function test_a_category_with_activities_is_not_deleted(): void
    {
        $category = Category::factory()->create(['name' => 'Taller']);
        Activity::factory(7)->for($category)->create();

        $this->from(route('admin.categories.index'))
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error', 'No se puede borrar «Taller» porque tiene 7 actividades.');

        $this->assertModelExists($category);
    }
}
