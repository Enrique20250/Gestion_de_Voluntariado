<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Voluntario de Prueba',
            'email' => 'voluntario@portal.com',
            'tipo_usuario' => 'voluntario',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Coordinador de Prueba',
            'email' => 'coordinador@portal.com',
            'tipo_usuario' => 'coordinador',
            'password' => Hash::make('12345678'),
        ]);
    }
}
