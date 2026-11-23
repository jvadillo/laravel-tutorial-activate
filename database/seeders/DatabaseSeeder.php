<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $ana = User::factory()->create([
            'name' => 'Ana García',
            'email' => 'ana@example.com',
        ]);

        $categories = collect([
            ['name' => 'Taller', 'slug' => 'taller'],
            ['name' => 'Charla', 'slug' => 'charla'],
            ['name' => 'Excursión', 'slug' => 'excursion'],
            ['name' => 'Deporte', 'slug' => 'deporte'],
        ])->mapWithKeys(fn (array $category) => [
            $category['slug'] => Category::create($category),
        ]);

        $activities = [
            ['category_id' => $categories['taller']->id, 'title' => 'Taller de Git y GitHub', 'description' => 'Aprende control de versiones con Git.', 'location' => 'Aula 101', 'starts_at' => '2026-11-20 16:00:00', 'capacity' => 20],
            ['category_id' => $categories['charla']->id, 'title' => 'Ciberseguridad para developers', 'description' => 'Buenas prácticas para proteger aplicaciones.', 'location' => 'Salón de actos', 'starts_at' => '2026-12-05 11:00:00', 'capacity' => 120],
            ['category_id' => $categories['excursion']->id, 'title' => 'Museo de la Ciencia', 'description' => 'Visita guiada por las instalaciones.', 'location' => 'Entrada principal', 'starts_at' => '2026-12-12 09:00:00', 'capacity' => 45],
            ['category_id' => $categories['deporte']->id, 'title' => 'Torneo de fútbol sala', 'description' => 'Competición deportiva entre estudiantes.', 'location' => 'Polideportivo', 'starts_at' => '2026-12-15 17:30:00', 'capacity' => 40],
            ['category_id' => $categories['taller']->id, 'title' => 'Taller de Docker desde cero', 'description' => 'Primeros pasos con contenedores.', 'location' => 'Laboratorio 2', 'starts_at' => '2027-01-14 16:00:00', 'capacity' => 18],
        ];

        foreach ($activities as $activity) {
            $model = new Activity($activity);
            $model->user_id = $ana->id;
            $model->save();
        }
    }
}
