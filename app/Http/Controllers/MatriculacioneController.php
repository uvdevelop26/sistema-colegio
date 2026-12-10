<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Ciudade;
use App\Models\CursoGrado;
use App\Models\Matriculacione;
use App\Models\Padre;
use App\Models\Paise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class MatriculacioneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $matriculaciones = Matriculacione::with(['alumno.persona', 'curso_grado', 'padre.persona'])
            ->get();

        return Inertia::render('Matriculaciones/Index', [
            'matriculaciones' => $matriculaciones,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alumnos = Alumno::query()
            ->with('persona:id,nombre,apellido,numero_documento')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $padres = Padre::query()
            ->with('persona:id,nombre,apellido,numero_documento')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $cursoGrados = CursoGrado::query()
            ->orderBy('id')
            ->get(['id', 'nombre', 'turno']);

        $ciudades = Ciudade::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        $paises = Paise::query()
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return Inertia::render('Matriculaciones/Create', [
            'alumnos' => $alumnos,
            'padres' => $padres,
            'cursoGrados' => $cursoGrados,
            'ciudades' => $ciudades,
            'paises' => $paises
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'anio_lectivo' => ['required', 'string', 'max:10'],
            'fecha_matricula' => ['required', 'date'],
            'monto_matricula' => ['required', 'numeric', 'decimal:0', 'min:0'],
            'estado_pago' => ['required', 'string', Rule::in(['pendiente', 'parcial', 'pagado'])],
            'observacion' => ['nullable', 'string', 'max:255'],
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'padre_id' => ['required', 'integer', 'exists:padres,id'],
            'curso_grado_id' => ['required', 'integer', 'exists:curso_grados,id'],
        ]);

        Matriculacione::create([
            'anio_lectivo' => $request->anio_lectivo,
            'fecha_matricula' => $request->fecha_matricula,
            'monto_matricula' => $request->monto_matricula,
            'estado_pago' => $request->estado_pago,
            'observacion' => $request->observacion,
            'alumno_id' => $request->alumno_id,
            'padre_id' => $request->padre_id,
            'curso_grado_id' => $request->curso_grado_id
        ]);

        return Redirect::route('matriculaciones.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Matriculacione $matriculacione)
    {
        $alumnos = Alumno::query()
            ->with('persona:id,nombre,apellido')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $padres = Padre::query()
            ->with('persona:id,nombre,apellido')
            ->orderBy('id')
            ->get(['id', 'persona_id']);

        $cursoGrados = CursoGrado::query()
            ->orderBy('id')
            ->get(['id', 'nombre']);

        return Inertia::render('Matriculaciones/Show', [
            'matriculacione' => [
                'id' => $matriculacione->id,
                'anio_lectivo' => $matriculacione->anio_lectivo,
                'fecha_matricula' => $matriculacione->fecha_matricula,
                'monto_matricula' => $matriculacione->monto_matricula,
                'estado_pago' => $matriculacione->estado_pago,
                'observacion' => $matriculacione->observacion,
                'alumno_id' => $matriculacione->alumno_id,
                'padre_id' => $matriculacione->padre_id,
                'curso_grado_id' => $matriculacione->curso_grado_id
            ],
            'alumnos' => $alumnos,
            'padres' => $padres,
            'cursoGrados' => $cursoGrados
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
    public function update(Request $request, Matriculacione $matriculacione)
    {
        $request->validate([
            'anio_lectivo' => ['required', 'string', 'max:10'],
            'fecha_matricula' => ['required', 'date'],
            'monto_matricula' => ['required', 'numeric', 'decimal:0', 'min:0'],
            'estado_pago' => ['required', 'string', Rule::in(['pendiente', 'parcial', 'pagado'])],
            'observacion' => ['nullable', 'string', 'max:255'],
            'alumno_id' => ['required', 'integer', 'exists:alumnos,id'],
            'padre_id' => ['required', 'integer', 'exists:padres,id'],
            'curso_grado_id' => ['required', 'integer', 'exists:curso_grados,id'],
        ]);

        $matriculacione->update([
            'anio_lectivo' => $request->anio_lectivo,
            'fecha_matricula' => $request->fecha_matricula,
            'monto_matricula' => $request->monto_matricula,
            'estado_pago' => $request->estado_pago,
            'observacion' => $request->observacion,
            'alumno_id' => $request->alumno_id,
            'padre_id' => $request->padre_id,
            'curso_grado_id' => $request->curso_grado_id
        ]);

        return Redirect::route("matriculaciones.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
