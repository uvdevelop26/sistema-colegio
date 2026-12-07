<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Redirect;
use App\Models\Administradore;
use App\Models\Cajero;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Ciudade;
use App\Models\Padre;
use App\Models\Paise;
use App\Models\Persona;
use App\Models\Profesore;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queries = ['search'];

        $users = User::orderBy('id', 'desc')
            ->with('persona.ciudade', 'roles')
            ->filter($request->only($queries))
            ->get();

        return Inertia::render('Users/Index', [
            'users' => $users,
            'filters' => $request->all($queries)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ciudades = Ciudade::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $paises = Paise::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $roles = Role::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('Users/Create', [
            'ciudades' => $ciudades,
            'paises' => $paises,
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        // Usamos una transacción para garantizar que si algo falla, no se guarde nada a medias
        DB::transaction(function () use ($request) {

            // Almacenar persona
            $persona = Persona::create([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'sexo' => $request->sexo,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'correo' => $request->correo,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'ciudade_id' => $request->ciudade_id,
            ]);

            // Obtener el nombre del rol para la condicional
            $role = Role::find($request->role);
            $roleName = strtolower($role->nombre ?? '');

            // Almacenar datos específicos según el rol
            if ($roleName === 'administrador') {
                Administradore::create([
                    'fecha_contratacion' => $request->fecha_contratacion_adm,
                    'observacion' => $request->observacion_adm,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'profesor') {
                Profesore::create([
                    'fecha_contratacion' => $request->fecha_contrat_prof,
                    'formacion_academica' => $request->formacion_academica,
                    'especialidad' => $request->especialidad,
                    'observacion' => $request->observacion_prof,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'padre') {
                Padre::create([
                    'parentesco' => $request->parentesco,
                    'observacion' => $request->observacion_padre,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'cajero') {
                Cajero::create([
                    'fecha_contratacion' => $request->fecha_contratacion_caj,
                    'turno' => $request->turno,
                    'observacion' => $request->observacion_caj,
                    'persona_id' => $persona->id,
                ]);
            }

            // Guardar datos de usuario
            $user = User::create([
                'username' => $request->username,
                'slug' => $request->slug,
                'password' => Hash::make($request->password),
                'estado' => $request->estado,
                'persona_id' => $persona->id,
            ]);

            // Usamos el ID del rol recibido directamente del request
            $user->roles()->attach($request->role);
        });

        // Redirección con mensaje de éxito (ajusta la ruta según tu estructura)
        return redirect()->route('users.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Cargamos otros datos necesarios
        $ciudades = Ciudade::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $paises = Paise::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $roles = Role::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        // Cargamos la persona y los roles del usuario de una vez
        $user->load(['persona.ciudade', 'roles']);

        $role = $user->roles->first();
        $roleName = strtolower($role->nombre ?? '');

        // Buscamos el perfil específico usando ->first() para que devuelva un objeto único y no una colección
        $perfilEspecifico = null;

        if ($persona = $user->persona) {
            if ($roleName === 'administrador') {
                $perfilEspecifico = $persona->administradores()->first(); // <- Usamos first()
            } elseif ($roleName === 'profesor') {
                $perfilEspecifico = $persona->profesores()->first(); // <- Usamos first()
            } elseif ($roleName === 'padre') {
                $perfilEspecifico = $persona->padres()->first(); // <- Usamos first()
            } elseif ($roleName === 'cajero') {
                $perfilEspecifico = $persona->cajeros()->first(); // <- Usamos first()
            }
        }

        // Retornamos la estructura completa a Inertia
        return Inertia::render(
            'Users/Show',
            [
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'slug' => $user->slug ?? null,
                    'estado' => $user->estado,
                    'role' => $role ? [
                        'id' => $role->id,
                        'nombre' => $role->nombre,
                        'slug' => $role->slug,
                    ] : null,
                    'persona' => $user->persona ? [
                        'id' => $user->persona->id,
                        'nombre' => $user->persona->nombre,
                        'apellido' => $user->persona->apellido,
                        'sexo' => $user->persona->sexo,
                        'tipo_documento' => $user->persona->tipo_documento,
                        'numero_documento' => $user->persona->numero_documento,
                        'fecha_nacimiento' => $user->persona->fecha_nacimiento,
                        'correo' => $user->persona->correo,
                        'telefono' => $user->persona->telefono,
                        'direccion' => $user->persona->direccion,
                        'ciudade_id' => $user->persona->ciudade->id ?? null,
                    ] : null,
                    // Ahora 'perfil' es un objeto plano, no una colección con corchetes [0]
                    'perfil' => $perfilEspecifico ? [
                        'fecha_contratacion' => $perfilEspecifico->fecha_contratacion ?? null,
                        'formacion_academica' => $perfilEspecifico->formacion_academica ?? null,
                        'especialidad' => $perfilEspecifico->especialidad ?? null,
                        'parentesco' => $perfilEspecifico->parentesco ?? null,
                        'turno' => $perfilEspecifico->turno ?? null,
                        'observacion' => $perfilEspecifico->observacion ?? null,
                    ] : null
                ],
                'ciudades' => $ciudades,
                'paises' => $paises,
                'roles' => $roles
            ],
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        DB::transaction(function () use ($request, $user) {

            $persona = $user->persona;

            // 1. Actualizar datos base de la persona
            $persona->update([
                'nombre' => $request->nombre,
                'apellido' => $request->apellido,
                'sexo' => $request->sexo,
                'tipo_documento' => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'correo' => $request->correo,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'ciudade_id' => $request->ciudade_id,
            ]);

            // 2. Obtener el nombre del nuevo rol seleccionado
            $role = Role::find($request->role);
            $roleName = strtolower($role->nombre ?? '');

            // 3. Limpiar perfiles anteriores por si el usuario cambió de rol en la edición
            // (Opcional pero recomendado para evitar datos huérfanos de roles viejos)
            $persona->administradores()->delete();
            $persona->profesores()->delete();
            $persona->padres()->delete();
            $persona->cajeros()->delete();

            // 4. Crear el perfil específico correspondiente al nuevo rol
            if ($roleName === 'administrador') {
                Administradore::create([
                    'fecha_contratacion' => $request->fecha_contratacion_adm,
                    'observacion' => $request->observacion_adm,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'profesor') {
                Profesore::create([
                    'fecha_contratacion' => $request->fecha_contratacion_prof, // Corregido el nombre del campo
                    'formacion_academica' => $request->formacion_academica,
                    'especialidad' => $request->especialidad,
                    'observacion' => $request->observacion_prof,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'padre') {
                Padre::create([
                    'parentesco' => $request->parentesco,
                    'observacion' => $request->observacion_padre,
                    'persona_id' => $persona->id,
                ]);
            } elseif ($roleName === 'cajero') {
                Cajero::create([
                    'fecha_contratacion' => $request->fecha_contratacion_caj,
                    'turno' => $request->turno,
                    'observacion' => $request->observacion_caj,
                    'persona_id' => $persona->id,
                ]);
            }

            // 5. Preparar datos de usuario (Contraseña opcional)
            $userData = [
                'username' => $request->username,
                'slug' => $request->slug,
                'estado' => $request->estado,
            ];

            // Solo actualizamos la contraseña si el usuario escribió una nueva en el formulario
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // 6. Sincronizar el rol (sync evita duplicados en la tabla pivot role_user)
            $user->roles()->sync([$request->role]);
        });

        return redirect()->route('users.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        $user->delete();

        return Redirect::route('users.index');
    }
}
