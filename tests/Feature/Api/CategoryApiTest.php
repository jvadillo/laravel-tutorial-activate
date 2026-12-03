<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_are_listed_with_their_activity_count(): void
    {
        $taller = Category::factory()->create(['name' => 'Taller', 'slug' => 'taller']);
        Category::factory()->create(['name' => 'Cultura', 'slug' => 'cultura']);
        Activity::factory(3)->for($taller)->create();

        $this->getJson(route('api.v1.categories.index'))
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Cultura')
            ->assertJsonPath('data.0.activities_count', 0)
            ->assertJsonPath('data.1.slug', 'taller')
            ->assertJsonPath('data.1.activities_count', 3);
    }

    public function test_activities_of_a_category_match_the_filtered_listing(): void
    {
        $taller = Category::factory()->create(['slug' => 'taller']);
        Activity::factory(2)->for($taller)->create();
        Activity::factory()->for($taller)->past()->create();
        Activity::factory()->create();

        $byCategory = $this->getJson('/api/v1/categories/taller/activities')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data', 'links', 'meta']);

        $filtered = $this->getJson('/api/v1/activities?category=taller');

        $this->assertSame($filtered->json('data'), $byCategory->json('data'));
    }

    public function test_unknown_category_returns_404_in_json(): void
    {
        $this->getJson('/api/v1/categories/no-existe/activities')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }
}
