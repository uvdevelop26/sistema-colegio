<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstitucioneRequest;
use App\Models\Ciudade;
use App\Models\Institucione;
use App\Models\Paise;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;


use Illuminate\Http\Request;

class InstitucioneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $queries = ['search'];

        $instituciones = Institucione::orderBy('id', 'desc')
            ->with('ciudade')
            ->filter($request->only($queries))
            ->get();

        return Inertia::render('Instituciones/Index', [
            'instituciones' => $instituciones,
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

        return Inertia::render('Instituciones/Create', [
            'ciudades' => $ciudades,
            'paises' => $paises
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InstitucioneRequest $request)
    {
        Institucione::create([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'encargado' => $request->encargado,
            'direccion' => $request->direccion,
            'slug' => $request->slug,
            'ciudade_id' => $request->ciudade_id
        ]);

        return Redirect::route("instituciones.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Institucione $institucione)
    {
        $ciudades = Ciudade::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $paises = Paise::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('Instituciones/Show', [
            'institucione' => [
                'id' => $institucione->id,
                'nombre' => $institucione->nombre,
                'telefono' => $institucione->telefono,
                'correo' => $institucione->correo,
                'encargado' => $institucione->encargado,
                'direccion' => $institucione->direccion,
                'slug' => $institucione->slug,
                'ciudade_id' => $institucione->ciudade_id
            ],
            'ciudades' => $ciudades,
            'paises' => $paises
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
    public function update(InstitucioneRequest $request, Institucione $institucione)
    {

        $institucione->update([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'encargado' => $request->encargado,
            'direccion' => $request->direccion,
            'slug' => $request->slug,
            'ciudade_id' => $request->ciudade_id
        ]);

        return Redirect::route("instituciones.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Institucione::find($id);

        $role->delete();

        return Redirect::route('instituciones.index');
    }
}
