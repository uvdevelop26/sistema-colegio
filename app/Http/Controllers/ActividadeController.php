<?php

namespace App\Http\Controllers;

use App\Models\Actividade;
use App\Models\Institucione;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class ActividadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instituciones = Institucione::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $actividades = Actividade::with('institucione')
            ->orderBy('fecha')
            ->get()
            ->map(fn($act) => [
                'id' => $act->id,
                'title' => $act->actividad, // Clave 'title' <- tu columna 'actividad'
                'start' => $act->fecha->format('Y-m-d'), // Clave 'start' <- tu columna 'fecha'
                'extendedProps' => [
                    'institucione_id' => $act->institucione_id,
                    'institucion_nombre' => $act->institucione?->nombre,
                ],
            ]);

        return Inertia::render('Actividades/Index', [
            'actividades' => $actividades,
            'instituciones' => $instituciones,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => ['required', 'date'],
            'actividad' => ['required', 'string', 'max:255'],
            'institucione_id' => ['required', 'integer']
        ]);

        Actividade::create([
            'fecha' => $request->fecha,
            'actividad' => $request->actividad,
            'institucione_id' => $request->institucione_id
        ]);

        return Redirect::route("actividades.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
    public function update(Request $request, Actividade $actividade)
    {
        $request->validate([
            'fecha' => ['required', 'date'],
            'actividad' => ['required', 'string', 'max:255'],
            'institucione_id' => ['required', 'integer']
        ]);

        $actividade->update([
            'fecha' => $request->fecha,
            'actividad' => $request->actividad,
            'institucione_id' => $request->institucione_id
        ]);

        return Redirect::route("actividades.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
