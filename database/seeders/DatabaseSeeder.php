<?php

namespace Database\Seeders;

use App\Models\Actividade;
use App\Models\Alumno;
use App\Models\Ciudade;
use App\Models\CursoGrado;
use App\Models\CursoMateria;
use App\Models\Institucione;
use App\Models\Nivele;
use App\Models\Paise;
use App\Models\Persona;
use App\Models\Profesore;
use App\Models\Role;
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
        //paises
        Paise::factory()->sequence(
            ['nombre' => 'Argentina'],
            ['nombre' => 'Paraguay'],
        )->count(2)->create();
        
        //ciudades
        Ciudade::factory()->sequence(
            ['nombre' => 'Asunción'],
            ['nombre' => 'Mauricio José Troche'],
        )->count(2)->create();

        //roles
        $roles = Role::factory()->sequence(
            ['nombre' => 'administrador'],
            ['nombre' => 'profesor'],
            ['nombre' => 'padre'],
            ['nombre' => 'cajero']
        )->count(4)->create();

        Institucione::factory(4)->create();

        //crear la persona administradora y el usuario administrador
        $personaAdmin = Persona::factory()->create();

        $adminUser = User::factory()->create([
            'username' => 'admin',
            'slug' => 'admin-123',
            'password' => bcrypt('admin123'),
            'estado' => 'activo',
            'persona_id' => $personaAdmin->id,
        ]);

        // Asignarle el rol de Administrador 
        $adminUser->roles()->attach($roles->where('nombre', 'administrador')->first()->id);

        // Crear el resto de datos aleatorios para pruebas generales
        Persona::factory(9)->create();

        //profesores
        Profesore::factory(4)->create();

        //niveles
        Nivele::factory()->sequence(
            ['nombre' => 'Primer Ciclo'],
            ['nombre' => 'Segundo Ciclo'],
            ['nombre' => 'Tercer Ciclo'],
            ['nombre' => 'Bachillerato'],
        )->count(4)->create();

        //cursos
        CursoGrado::factory()->sequence(
            ['nombre' => 'Primer Grado'],
            ['nombre' => 'Segundo Grado'],
            ['nombre' => 'Tercer Grado'],
            ['nombre' => 'Cuarto Grado'],
        )->count(4)->create();

        //alumnos
        Alumno::factory(5)->create();

        //actividades
        Actividade::factory(5)->create();
    }
}
