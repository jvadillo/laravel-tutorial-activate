<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear las categorías
        $categoryNames = ['Taller', 'Charla', 'Excursión', 'Deporte', 'Hackathon'];
        $categories = [];

        foreach ($categoryNames as $name) {
            $category = Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
            $categories[] = $category;
        }

        // 2. Crear usuarios
        $demo = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'demo@activate.test',
        ]);

        // Administración (sesión 9): puede editar y borrar cualquier actividad y entrar en /admin
        User::factory()->admin()->create([
            'name' => 'Administración',
            'email' => 'admin@activate.test',
        ]);

        $users = User::factory(10)->create();
        // Añadir el usuario demo a la lista de usuarios
        $users->push($demo);

        // 3. Crear actividades futuras
        $activities = Activity::factory(24)
            ->recycle($users)
            ->recycle($categories)
            ->create();

        // 4. Crear actividades pasadas
        Activity::factory(6)
            ->past()
            ->recycle($users)
            ->recycle($categories)
            ->create();

        // 5. Asignar asistentes a cada actividad
        foreach ($activities as $activity) {
            // Obtener usuarios que no han creado la actividad
            $availableUsers = [];
            foreach ($users as $user) {
                if ($user->id != $activity->user_id) {
                    $availableUsers[] = $user->id;
                }
            }
            // Elegir entre 0 y 6 asistentes aleatorios
            $numberOfAttendees = rand(0, 6);
            $attendees = collect($availableUsers)
                ->random(min($numberOfAttendees, count($availableUsers)));
            // Guardar la relación entre actividad y asistentes
            $activity->attendees()->attach($attendees);
        }

        // 6. Categoría sin actividades (para ver el estado vacío)
        Category::create(['name' => 'Cultura', 'slug' => 'cultura']);

        // 7. Mensajes de contacto, unos leídos y otros no (sesión 7)
        ContactMessage::factory(5)->create();
        ContactMessage::factory(3)->read()->create();
    }
}
