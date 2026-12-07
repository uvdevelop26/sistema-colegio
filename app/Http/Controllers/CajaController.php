<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Cajero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Illuminate\Validation\Rule;

class CajaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function abrir()
    {
        $user = auth()->user();

        // Determinar si el usuario es cajero
        $esCajero = $user->roles()
            ->where('nombre', 'cajero')
            ->exists();

        // Si es administrador, mostrar todas las cajas abiertas
        if (!$esCajero) {
            $cajas = Caja::where('estado', 'abierta')
                ->with('cajero.persona')
                ->latest('fecha_apertura')
                ->get();

            $cajaUsuario = null;

        } else {

            // Obtener la caja abierta del cajero autenticado
            $cajero = $user->persona->cajero;

            $cajaUsuario = $cajero
                ? Caja::where('estado', 'abierta')
                    ->where('cajero_id', $cajero->id)
                    ->with('cajero.persona')
                    ->latest('fecha_apertura')
                    ->get()
                : collect();

            $cajas = collect();
        }

        return Inertia::render('AbrirCajas/Index', [
            'cajas' => $cajas,
            'cajaUsuario' => $cajaUsuario,
        ]);
    }
    public function cerrar()
    {
        $user = auth()->user();

        // Verificar roles
        $esAdministrador = $user->roles()
            ->where('nombre', 'administrador')
            ->exists();

        $esCajero = $user->roles()
            ->where('nombre', 'cajero')
            ->exists();

        // Inicializar colecciones
        $cajasAbiertas = collect();
        $cajasCerradas = collect();
        $cajaUsuario = collect();

        // Historial de cajas cerradas
        $cajasCerradas = Caja::where('estado', 'cerrada')
            ->with('cajero.persona')
            ->latest('fecha_cierre')
            ->get();

        // Administrador: visualizar todas las cajas abiertas
        if ($esAdministrador) {

            $cajasAbiertas = Caja::where('estado', 'abierta')
                ->with('cajero.persona')
                ->latest('fecha_apertura')
                ->get();

        }

        // Cajero: visualizar solamente sus propias cajas abiertas
        elseif ($esCajero) {

            $cajero = $user->persona?->cajero;

            if ($cajero) {
                $cajaUsuario = Caja::where('estado', 'abierta')
                    ->where('cajero_id', $cajero->id)
                    ->with('cajero.persona')
                    ->latest('fecha_apertura')
                    ->get();
            }

        }

        return Inertia::render('CerrarCajas/Index', [
            'cajasAbiertas' => $cajasAbiertas,
            'cajasCerradas' => $cajasCerradas,
            'cajaUsuario' => $cajaUsuario,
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
        $cajeros = Cajero::orderBy('id', 'desc')
            ->with('persona.users')
            ->get();

        return Inertia::render('AbrirCajas/Create', [
            'cajeros' => $cajeros
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'monto_inicial' => ['required', 'numeric', 'decimal:0', 'min:0'],
            'monto_final' => ['nullable', 'numeric', 'decimal:0', 'min:0'],
            'fecha_apertura' => ['required', 'date'],
            'fecha_cierre' => ['nullable', 'date', 'after_or_equal:fecha_apertura'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'cajero_id' => ['required', 'integer', 'exists:cajeros,id'],
        ]);

        Caja::create([
            'monto_inicial' => $request->monto_inicial,
            'monto_final' => $request->monto_final,
            'fecha_apertura' => $request->fecha_apertura,
            'fecha_cierre' => $request->fecha_cierre,
            'observacion' => $request->observacion,
            'cajero_id' => $request->cajero_id,
        ]);

        return Redirect::route("cajas.abrir");
    }

    /**
     * Display the specified resource.
     */
    public function show(Caja $caja)
    {
        $cajeros = Cajero::orderBy('id', 'desc')
            ->with('persona.users')
            ->get();

        return Inertia::render('CerrarCajas/Show', [
            'caja' => [
                'id' => $caja->id,
                'monto_inicial' => $caja->monto_inicial,
                'fecha_apertura' => $caja->fecha_apertura,
                'fecha_cierre' => $caja->fecha_cierre,
                'estado' => $caja->estado,
                'observacion' => $caja->observacion,
                'cajero_id' => $caja->cajero_id
            ],
            'cajeros' => $cajeros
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
    public function update(Request $request, Caja $caja)
    {
        $request->validate([
            'monto_inicial' => ['required', 'numeric', 'decimal:0', 'min:0'],
            'monto_final' => ['required', 'numeric', 'decimal:0', 'min:0'],
            'fecha_apertura' => ['required', 'date'],
            'fecha_cierre' => ['required', 'date', 'after_or_equal:fecha_apertura'],
            'estado' => ['required', 'string', Rule::in(['cerrada'])],
            'observacion' => ['required', 'string', 'max:255'],
            'cajero_id' => ['required', 'integer', 'exists:cajeros,id'],
        ]);

        $caja->update([
            'monto_inicial' => $request->monto_inicial,
            'monto_final' => $request->monto_final,
            'fecha_apertura' => $request->fecha_apertura,
            'fecha_cierre' => $request->fecha_cierre,
            'estado' => $request->estado,
            'observacion' => $request->observacion,
            'cajero_id' => $request->cajero_id,
        ]);

        return Redirect::route("cajas.cerrar");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
