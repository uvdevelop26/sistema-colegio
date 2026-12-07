<?php

namespace App\Http\Controllers;

use App\Models\CursoGrado;
use App\Models\Nivele;
use App\Models\Profesore;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;


class CursoGradoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queries = ['search'];

        $cursoGrados = CursoGrado::orderBy('id', 'desc')
            ->with('nivele', 'profesore.persona')
            ->filter($request->only($queries))
            ->get();

        return Inertia::render('CursoGrados/Index', [
            'cursoGrados' => $cursoGrados,
            'filters' => $request->all($queries)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profesores = Profesore::query()
            ->with('persona:id,nombre,apellido')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $niveles = Nivele::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('CursoGrados/Create', [
            'profesores' => $profesores,
            'niveles' => $niveles
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'turno' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'max:255', 'string'],
            'slug' => ['required', 'string', 'max:255', 'unique:curso_grados,slug'],
            'nivele_id' => ['required', 'integer'],
            'profesore_id' => ['nullable', 'integer']
        ]);

        CursoGrado::create([
            'nombre' => $request->nombre,
            'turno' => $request->turno,
            'descripcion' => $request->descripcion,
            'slug' => $request->slug,
            'nivele_id' => $request->nivele_id,
            'profesore_id' => $request->profesore_id
        ]);

        return Redirect::route("curso_grados.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(CursoGrado $cursoGrado)
    {
        $profesores = Profesore::query()
            ->with('persona:id,nombre,apellido')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $niveles = Nivele::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('CursoGrados/Show', [
            'cursoGrado' => [
                'id' => $cursoGrado->id,
                'nombre' => $cursoGrado->nombre,
                'turno' => $cursoGrado->turno,
                'descripcion' => $cursoGrado->descripcion,
                'slug' => $cursoGrado->slug,
                'nivele_id' => $cursoGrado->nivele_id,
                'profesore_id' => $cursoGrado->profesore_id,
            ],
            'profesores' => $profesores,
            'niveles' => $niveles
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
    public function update(Request $request, CursoGrado $cursoGrado)
    {
        //realizar las validaciones
        $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'turno' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                Rule::unique('curso_grados', 'slug')->ignore($cursoGrado->id),
            ],
            'nivele_id' => ['required', 'integer'],
            'profesore_id' => ['nullable', 'integer'],
        ]);

        //actualizar el registro
        $cursoGrado->update([
            'nombre' => $request->nombre,
            'turno' => $request->turno,
            'descripcion' => $request->descripcion,
            'slug' => $request->slug,
            'nivele_id' => $request->nivele_id,
            'profesore_id' => $request->profesore_id
        ]);

        return Redirect::route("curso_grados.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
