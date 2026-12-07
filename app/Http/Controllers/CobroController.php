<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Matriculacione;
use App\Models\Padre;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CobroController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function createMatricula(Caja $caja)
    {
        $padres = Padre::query()
            ->with('persona:id,nombre,apellido')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $matriculaciones = Matriculacione::query()
            ->with([
                'alumno.persona:id,nombre,apellido',
                'padre.persona:id,nombre,apellido',
                'curso_grado:id,nombre', 
            ])
            ->where('estado_pago', 'pendiente')
            ->orderBy('id')
            ->get([
                'id',
                'alumno_id',
                'padre_id',
                'curso_grado_id', 
                'anio_lectivo',
                'monto_matricula',
                'estado_pago',
            ]);

        if ($caja->estado !== 'abierta') {
            return redirect()
                ->route('cajas.abrir')
                ->with('error', 'La caja seleccionada no está abierta.');
        }

        return Inertia::render('Cobros/Matriculas/Create', [
            'caja' => $caja,
            'padres' => $padres,
            'matriculaciones' => $matriculaciones
            // Aquí pasas las matrículas pendientes/disponibles para cobrar
        ]);
    }

    public function index()
    {
        //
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
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
