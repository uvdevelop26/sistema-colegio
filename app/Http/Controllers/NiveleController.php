<?php

namespace App\Http\Controllers;

use App\Models\Institucione;
use App\Models\Nivele;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;

class NiveleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queries = ['search'];

        $niveles = Nivele::orderBy('id', 'desc')
            ->with('institucione.ciudade')
            ->filter($request->only($queries))
            ->get();

        return Inertia::render('Niveles/Index', [
            'niveles' => $niveles,
            'filters' => $request->all($queries)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $instituciones = Institucione::get();

        return Inertia::render('Niveles/Create', [
            'instituciones' => $instituciones
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:50', 'unique:niveles,nombre'],
            'descripcion' => ['nullable', 'max:255', 'string'],
            'slug' => ['required', 'string', 'max:255', 'unique:niveles,slug'],
            'institucione_id' => ['required', 'integer']
        ]);

        Nivele::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'slug' => $request->slug,
            'institucione_id' => $request->institucione_id
        ]);

        return Redirect::route("niveles.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Nivele $nivele)
    {
        $instituciones = Institucione::get();

         return Inertia::render('Niveles/Show', [
            'nivele' => [
                'id' => $nivele->id,
                'nombre' => $nivele->nombre,
                'descripcion' => $nivele->descripcion,
                'slug' => $nivele->slug,
                'institucione_id' => $nivele->institucione_id,
            ],
            'instituciones' => $instituciones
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
    public function update(Request $request, Nivele $nivele)
    {
        //realizar las validaciones
        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:50',
                Rule::unique('niveles', 'nombre')->ignore($nivele->id),
            ],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                Rule::unique('niveles', 'slug')->ignore($nivele->id),
            ],
            'institucione_id' => ['required', 'integer']
        ]);
        //actualizar el registro
        $nivele->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'slug' => $request->slug,
            'institucione_id' => $request->institucione_id
        ]);

        return Redirect::route("niveles.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $nivele = Nivele::find($id);

        $nivele->delete();

        return Redirect::route('niveles.index');
    }
}
