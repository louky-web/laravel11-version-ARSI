<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classe;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer les rôles de base
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $profRole = Role::firstOrCreate(['name' => 'professor']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // 2. Créer le compte Admin par défaut s'il n'existe pas
        $admin = User::firstOrCreate(
            ['email' => 'admin@iit.tn'],
            [
                'name' => 'Administrateur Système',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );
        $admin->assignRole('admin');

        // 3. Créer une classe de base si la base est vide
        if (Classe::count() == 0) {
            Classe::create(['name' => 'L3 - Informatique', 'department' => 'STIC', 'level' => 'Licence 3', 'campus' => 'ons']);
        }
        
        echo "✅ Base de données initialisée avec succès ! (Admin: admin@iit.tn / password)";
    }
}