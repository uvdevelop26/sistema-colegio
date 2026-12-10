<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Cobro;
use App\Models\Matriculacione;
use App\Models\Padre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
                'alumno.persona:id,nombre,apellido,numero_documento',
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

    public function createCuota(Caja $caja)
    {
        $matriculaciones = Matriculacione::query()
            ->with([
                'alumno.persona:id,nombre,apellido,numero_documento',
                'padre.persona:id,nombre,apellido',
                'curso_grado:id,nombre',
            ])
            ->where('estado_pago', 'pagado')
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

        return Inertia::render('Cobros/Cuotas/Create', [
            'caja' => $caja,
            'matriculaciones' => $matriculaciones
            // Aquí pasas las matrículas pendientes/disponibles para cobrar
        ]);
    }

    public function storeMatricula(Request $request, Caja $caja)
    {
        $validated = $request->validate([
            'numero_recibo' => [
                'required',
                'string',
                'max:100',
                Rule::unique('cobros', 'numero_recibo'),
            ],
            'fecha_pago' => ['required', 'date'],
            'metodo_pago' => [
                'required',
                'string',
                'max:100',
                Rule::in(['efectivo', 'transferencia']),
            ],
            'monto_pagado' => ['required', 'numeric', 'decimal:0', 'min:1'],
            'cuota_id' => ['nullable', 'integer', 'exists:cuotas,id'],
            'matriculacione_id' => ['required', 'integer', 'exists:matriculaciones,id'],
            'padre_id' => ['required', 'integer', 'exists:padres,id'],
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
        ]);

        if ((int) $validated['caja_id'] !== (int) $caja->id) {
            throw ValidationException::withMessages([
                'caja_id' => 'La caja enviada no coincide con la caja activa.',
            ]);
        }

        DB::transaction(function () use ($validated, $caja) {
            $cajaActual = Caja::whereKey($caja->id)->lockForUpdate()->first();

            if (!$cajaActual || $cajaActual->estado !== 'abierta') {
                throw ValidationException::withMessages([
                    'caja_id' => 'Solo se pueden registrar cobros en una caja abierta.',
                ]);
            }

            $matricula = Matriculacione::whereKey($validated['matriculacione_id'])
                ->lockForUpdate()
                ->firstOrFail();

            Cobro::create([
                'numero_recibo' => $validated['numero_recibo'],
                'fecha_pago' => $validated['fecha_pago'],
                'metodo_pago' => $validated['metodo_pago'],
                'monto_pagado' => $validated['monto_pagado'],
                'cuota_id' => $validated['cuota_id'] ?? null,
                'matriculacione_id' => $matricula->id,
                'padre_id' => $matricula->padre_id ?? $validated['padre_id'],
                'caja_id' => $cajaActual->id,
            ]);

            // Si el cobro cubre el total de la matrícula, marca como pagada
            if ((float) $validated['monto_pagado'] >= (float) $matricula->monto_matricula) {
                $matricula->update(['estado_pago' => 'pagado']);
            }
        });

        return Redirect::route('cajas.abrir')
            ->with('success', 'Cobro de matrícula registrado correctamente.');
    }

    public function storeCuota(Request $request, Caja $caja)
    {
        $validated = $request->validate([
            //VALIDAMOS CAMPOS DE CUOTAS
            'mes' => ['required', 'string', 'max:100'],
            'monto'=>  ['required', 'numeric', 'decimal:0', 'min:1'],
            'fecha_vencimiento' => ['required', 'date'],
            'estado' => [
                'required',
                'string',
                'max:100',
                Rule::in(['pendiente', 'pagado']),
            ],
            'matriculacione_id' => ['required', 'integer', 'exists:matriculaciones,id'],
            //VALIDACIONES TABLA COBROS
            'numero_recibo' => [
                'required',
                'string',
                'max:100',
                Rule::unique('cobros', 'numero_recibo'),
            ],
            'fecha_pago' => ['required', 'date'],
            'metodo_pago' => [
                'required',
                'string',
                'max:100',
                Rule::in(['efectivo', 'transferencia']),
            ],
            'monto_pagado' => ['required', 'numeric', 'decimal:0', 'min:1'],
            'cuota_id' => ['required', 'integer', 'exists:cuotas,id'],
            'matriculacione_id_cobro' => ['nullable', 'integer', 'exists:matriculaciones,id'],
            'padre_id' => ['required', 'integer', 'exists:padres,id'],
            'caja_id' => ['required', 'integer', 'exists:cajas,id'],
        ]);

        if ((int) $validated['caja_id'] !== (int) $caja->id) {
            throw ValidationException::withMessages([
                'caja_id' => 'La caja enviada no coincide con la caja activa.',
            ]);
        }

        DB::transaction(function () use ($validated, $caja) {
            $cajaActual = Caja::whereKey($caja->id)->lockForUpdate()->first();

            if (!$cajaActual || $cajaActual->estado !== 'abierta') {
                throw ValidationException::withMessages([
                    'caja_id' => 'Solo se pueden registrar cobros en una caja abierta.',
                ]);
            }

           /*  $matricula = Matriculacione::whereKey($validated['matriculacione_id'])
                ->lockForUpdate()
                ->firstOrFail(); */

            /* Cobro::create([
                'numero_recibo' => $validated['numero_recibo'],
                'fecha_pago' => $validated['fecha_pago'],
                'metodo_pago' => $validated['metodo_pago'],
                'monto_pagado' => $validated['monto_pagado'],
                'cuota_id' => $validated['cuota_id'] ?? null,
                'matriculacione_id' => $matricula->id,
                'padre_id' => $matricula->padre_id ?? $validated['padre_id'],
                'caja_id' => $cajaActual->id,
            ]); */

            // Si el cobro cubre el total de la matrícula, marca como pagada
           /*  if ((float) $validated['monto_pagado'] >= (float) $matricula->monto_matricula) {
                $matricula->update(['estado_pago' => 'pagado']);
            } */
        });

        return Redirect::route('cajas.abrir')
            ->with('success', 'Cobro de matrícula registrado correctamente.');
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
