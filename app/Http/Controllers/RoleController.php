<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queries = ['search'];

        $roles = Role::orderBy('id', 'desc')
            ->filter($request->only($queries))
            ->get();

        return Inertia::render('Roles/Index', [
            'roles' => $roles,
            'filters' => $request->all($queries)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Roles/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
        $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:roles,nombre'],
            'descripcion' => ['nullable', 'max:255', 'string'],
            'estado' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:255', 'unique:roles,slug']
        ]);

        Role::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado,
            'slug' => $request->slug
        ]);

        return Redirect::route("roles.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        return Inertia::render('Roles/Show', [
            'role' => [
                'id' => $role->id,
                'nombre' => $role->nombre,
                'estado' => $role->estado,
                'descripcion' => $role->descripcion,
                'slug' => $role->slug
            ]
        ]);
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
    public function update(Request $request, Role $role)
    {
        //realizar las validaciones
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'nombre')->ignore($role->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'estado' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                Rule::unique('roles', 'slug')->ignore($role->id),
            ]
        ]);
        //actualizar el registro
        $role->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'estado' => $request->estado,
            'slug' => $request->slug
        ]);

        return Redirect::route("roles.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::find($id);

        $role->delete();

        return Redirect::route('roles.index');
    }
}
