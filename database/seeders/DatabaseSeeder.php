<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Activar la protecció d'assignació massiva $fillable[] i $guarded[]
        Model::reguard(); 
    try {
            // Executing seeders
            $this->command->info('Executant Seeders ...');
            $this->call([
                RoleSeeder::class,
                UserSeeder::class
            ]);

            // Executing factories
            $this->command->info('Executant Factories ...');
            User::factory(100)->create();
        } catch (\Exception $e) {
            $this->command->error('Error en els Seeders: ' . $e->getMessage());
        }
    }
}
