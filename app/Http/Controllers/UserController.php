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
        $queries = ['search', 'role'];

        $roles = Role::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $users = User::orderBy('id', 'desc')
            ->with('persona.ciudade', 'roles')
            ->filter($request->only($queries))
            ->paginate(8);


        return Inertia::render('Users/Index', [
            'users' => $users,
            'roles' => $roles,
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

        $personas = Persona::query()
            ->orderBy('id')
            ->with(['ciudade.paise'])
            ->get();

        return Inertia::render('Users/Create', [
            'ciudades' => $ciudades,
            'paises' => $paises,
            'roles' => $roles,
            'personas' => $personas
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        DB::transaction(function () use ($request) {

            // 1. Buscar si la persona ya existe
            $persona = Persona::firstOrCreate(
                [
                    'numero_documento' => $request->numero_documento,
                ],
                [
                    'nombre' => $request->nombre,
                    'apellido' => $request->apellido,
                    'sexo' => $request->sexo,
                    'tipo_documento' => $request->tipo_documento,
                    'fecha_nacimiento' => $request->fecha_nacimiento,
                    'correo' => $request->correo,
                    'telefono' => $request->telefono,
                    'direccion' => $request->direccion,
                    'ciudade_id' => $request->ciudade_id,
                ]
            );

            // 2. Obtener el rol seleccionado
            $role = Role::findOrFail($request->role);

            // 3. Comprobar si la persona ya tiene un usuario
            // asociado al mismo rol
            $usuarioExistente = User::where('persona_id', $persona->id)
                ->whereHas('roles', function ($query) use ($role) {
                    $query->where('roles.id', $role->id);
                })
                ->exists();

            if ($usuarioExistente) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'role' => 'Esta persona ya tiene un usuario con el rol seleccionado.',
                ]);
            }

            // 4. Crear el perfil correspondiente si todavía no existe
            switch ($role->id) {

                case Role::ADMINISTRADOR:

                    $persona->administradores()->firstOrCreate(
                        [],
                        [
                            'fecha_contratacion' => $request->fecha_contratacion_adm,
                            'observacion' => $request->observacion_adm,
                        ]
                    );

                    break;

                case Role::PROFESOR:

                    $persona->profesores()->firstOrCreate(
                        [],
                        [
                            'fecha_contratacion' => $request->fecha_contrat_prof,
                            'formacion_academica' => $request->formacion_academica,
                            'especialidad' => $request->especialidad,
                            'observacion' => $request->observacion_prof,
                        ]
                    );

                    break;

                case Role::PADRE: //padre

                    $persona->padres()->firstOrCreate(
                        [],
                        [
                            'parentesco' => $request->parentesco,
                            'observacion' => $request->observacion_padre,
                        ]
                    );

                    break;

                case Role::CAJERO:

                    $persona->cajeros()->firstOrCreate(
                        [],
                        [
                            'fecha_contratacion' => $request->fecha_contratacion_caj,
                            'turno' => $request->turno,
                            'observacion' => $request->observacion_caj,
                        ]
                    );

                    break;

                default:

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'role' => 'El rol seleccionado no es válido.',
                    ]);
            }

            // 5. Crear el usuario
            $user = User::create([
                'username' => $request->username,
                'slug' => $request->slug,
                'password' => Hash::make($request->password),
                'estado' => $request->estado,
                'persona_id' => $persona->id,
            ]);

            // 6. Asignar el rol al usuario
            $user->roles()->attach($role->id);

        });

        // 7. Redireccionar después de completar la transacción
        return Redirect::route('users.index')
            ->with('exito', 'Usuario guardado con éxito.');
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
        $role_id = $role->id ?? null;

        // Buscamos el perfil específico usando ->first() para que devuelva un objeto único y no una colección
        $perfilEspecifico = null;

        if ($persona = $user->persona) {
            if ($role_id === 1) {
                $perfilEspecifico = $persona->administradores()->first();
            } elseif ($role_id === 2) {
                $perfilEspecifico = $persona->profesores()->first();
            } elseif ($role_id === 3) {
                $perfilEspecifico = $persona->padres()->first();
            } elseif ($role_id === 4) {
                $perfilEspecifico = $persona->cajeros()->first();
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

            // 1. Obtener y bloquear la persona para evitar
            // operaciones simultáneas sobre sus usuarios.
            $persona = Persona::whereKey($user->persona_id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Obtener el rol seleccionado mediante su ID.
            $role = Role::findOrFail($request->role);

            // 3. Comprobar que la persona no tenga otro usuario
            // con el mismo rol (excluyendo el usuario actual).
            $usuarioExistente = User::where('persona_id', $persona->id)
                ->where('id', '!=', $user->id)
                ->whereHas('roles', function ($query) use ($role) {
                    $query->where('roles.id', $role->id);
                })
                ->exists();

            if ($usuarioExistente) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'role_id' => 'Esta persona ya tiene otro usuario con el rol seleccionado.',
                ]);
            }

            // 4. Actualizar los datos personales.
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

            // 5. Actualizar o crear únicamente el perfil
            // correspondiente al nuevo rol seleccionado.
            switch ($role->id) {

                case Role::ADMINISTRADOR:

                    $persona->administradores()->updateOrCreate([], [
                        'fecha_contratacion' => $request->fecha_contratacion_adm,
                        'observacion' => $request->observacion_adm,
                    ]);

                    break;

                case Role::PROFESOR:

                    $persona->profesores()->updateOrCreate([], [
                        'fecha_contratacion' => $request->fecha_contratacion_prof,
                        'formacion_academica' => $request->formacion_academica,
                        'especialidad' => $request->especialidad,
                        'observacion' => $request->observacion_prof,
                    ]);

                    break;

                case Role::PADRE:

                    $persona->padres()->updateOrCreate([], [
                        'parentesco' => $request->parentesco,
                        'observacion' => $request->observacion_padre,
                    ]);

                    break;

                case Role::CAJERO:

                    $persona->cajeros()->updateOrCreate([], [
                        'fecha_contratacion' => $request->fecha_contratacion_caj,
                        'turno' => $request->turno,
                        'observacion' => $request->observacion_caj,
                    ]);

                    break;

                default:

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'role' => 'El rol seleccionado no es válido.',
                    ]);
            }

            // 6. Preparar los datos del usuario.
            $userData = [
                'username' => $request->username,
                'slug' => $request->slug,
                'estado' => $request->estado,
            ];

            // Actualizar la contraseña solamente si se proporciona una nueva.
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // 7. Sincronizar el rol del usuario.
            $user->roles()->sync([$role->id]);

        });

        return Redirect::route('users.show', $user)
            ->with('exito', 'Usuario actualizado con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if ($user->username === 'admin') {
            return Redirect::back()->with('error', 'No puedes eliminar este usuario');
        }

        $user->delete();

        return Redirect::route('users.index')->with('exito', 'Usuario eliminado con éxito');
    }
}
