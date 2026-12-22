<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Category;
use App\Models\Incident;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuari d'inici
        $user = new User();
        $user->first_name = "admin";
        $user->last_name = "admin";
        $user->email = "admin@footballib.com";
        $user->password = Hash::make('12345678');
        $user->role_id = Role::where('name', 'admin')->value('id');  // 'value('id')' retorna l’id del primer 'Role' que coincideixi amb la condició, o null si no existeix cap.
        $user->dni = fake()->unique()->regexify('[0-9]{8}[A-Z]');    // equivalent a 'Role::where('name', 'admin')->first()->id;'
        $user->phone = "971123456";
        $user->save();

        $jsonData = file_get_contents(env('APP_TEMP') . 'ex2627.json');
        $usuaris = json_decode($jsonData, true);

        try {
            $gestorRoleId = Role::where('name', 'visitant')->value('id');

            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                $newUser = User::create([
                    'first_name'        => $usuari['first_name'],
                    'last_name'         => $usuari['last_name'],
                    'dni'               => $usuari['dni'],
                    'email'             => $usuari['email'],
                    'email_verified_at' => now(),
                    'phone'             => $usuari['phone'],
                    'password'          => Hash::make('password'),
                    'role_id'           => $gestorRoleId,
                ]);
                foreach ($usuari['incidents'] as $incident) {
                    $category = Category::firstOrCreate(['name' => $incident['category']]);  // CORRECCIÓ: he pujat aquesta instrucció
                    $incident = Incident::create([
                        'category_id'   => $category->id,
                        'user_id'       => $newUser->id,
                        'title'         => $incident['title'],
                        'description'   => $incident['description'],
                        'priority'      => $incident['priority']
                    ]);
                    //$newUser->incidents()->attach($incident->id);  // CORRECCIÓ: no pots fer 'attach' perquè la relació M:N està creada de manera incoherent
                    
                    //$incident->category()->attach($category->id);
                } 
            }
        } catch (\Exception $e) {
            // Manejar la excepción, por ejemplo, registrar el error
            \Log::error('Error al crear usuario: ' . $e->getMessage());
        }
    }
}
