<?php

namespace Tests\Feature\Api;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ping_returns_json(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJson(['pong' => true]);
    }

    public function test_unknown_api_route_returns_404_in_json(): void
    {
        $this->getJson('/api/no-existe')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_index_returns_paginated_upcoming_activities(): void
    {
        Activity::factory(12)->create();
        Activity::factory()->past()->create(['title' => 'Actividad pasada']);

        $this->getJson(route('api.v1.activities.index'))
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', 12)
            ->assertJsonStructure([
                'data' => [[
                    'id', 'title', 'description', 'location', 'starts_at', 'capacity',
                    'attendees_count', 'available_spots',
                    'category' => ['id', 'name', 'slug'],
                    'organizer' => ['id', 'name'],
                    'links' => ['self', 'web'],
                ]],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonMissing(['title' => 'Actividad pasada']);
    }

    public function test_show_returns_one_activity_without_private_data(): void
    {
        $organizer = User::factory()->create(['email' => 'lucia@activate.test']);
        $activity = Activity::factory()->for($organizer, 'organizer')->create(['capacity' => 18]);
        $activity->attendees()->attach(User::factory(5)->create());

        $this->getJson(route('api.v1.activities.show', $activity))
            ->assertOk()
            ->assertJsonPath('data.id', $activity->id)
            ->assertJsonPath('data.organizer', ['id' => $organizer->id, 'name' => $organizer->name])
            ->assertJsonPath('data.attendees_count', 5)
            ->assertJsonPath('data.available_spots', 13)
            ->assertJsonPath('data.starts_at', $activity->starts_at->toIso8601String())
            ->assertJsonMissingPath('data.user_id')
            ->assertJsonMissingPath('data.created_at')
            ->assertDontSee('lucia@activate.test');
    }

    public function test_show_of_a_missing_activity_returns_404_in_json(): void
    {
        $this->getJson('/api/v1/activities/99999')
            ->assertNotFound()
            ->assertJsonStructure(['message']);
    }

    public function test_activities_can_be_filtered_by_search_and_category(): void
    {
        $taller = Category::factory()->create(['slug' => 'taller']);
        $charla = Category::factory()->create(['slug' => 'charla']);
        Activity::factory()->for($taller)->create(['title' => 'Taller de Git']);
        Activity::factory()->for($taller)->create(['title' => 'Taller de Docker']);
        Activity::factory()->for($charla)->create(['title' => 'Charla sobre Git']);

        $response = $this->getJson('/api/v1/activities?search=git&category=taller')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Taller de Git');

        $this->assertStringContainsString('category=taller', $response->json('links.first'));
    }

    public function test_search_does_not_bring_past_activities(): void
    {
        Activity::factory()->past()->create(['title' => 'Otra', 'description' => 'Hablaremos de Git y mucho más.']);

        $this->getJson('/api/v1/activities?search=git')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_per_page_is_limited_between_1_and_50(): void
    {
        Activity::factory(3)->create();

        $this->getJson('/api/v1/activities?per_page=1000')->assertJsonPath('meta.per_page', 50);
        $this->getJson('/api/v1/activities?per_page=0')->assertJsonPath('meta.per_page', 1);
        $this->getJson('/api/v1/activities?per_page=2')->assertJsonCount(2, 'data');
    }

    public function test_activities_can_be_filtered_by_date_range(): void
    {
        Activity::factory()->create(['title' => 'En diciembre', 'starts_at' => now()->addDays(10)->setTime(10, 0)]);
        Activity::factory()->create(['title' => 'Más adelante', 'starts_at' => now()->addDays(60)->setTime(10, 0)]);

        $from = now()->addDays(5)->format('Y-m-d');
        $to = now()->addDays(20)->format('Y-m-d');

        $this->getJson("/api/v1/activities?from={$from}&to={$to}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'En diciembre');
    }

    public function test_an_invalid_date_returns_422_in_json(): void
    {
        $this->getJson('/api/v1/activities?from=31-12-2026')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('from');
    }

    public function test_api_errors_are_json_even_without_the_accept_header(): void
    {
        $this->get('/api/v1/activities/99999')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/json');
    }
}
