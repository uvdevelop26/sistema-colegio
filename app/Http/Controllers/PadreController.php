<?php

namespace App\Http\Controllers;

use App\Models\Padre;
use App\Models\Persona;
use Faker\Provider\Person;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PadreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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
         $request->validate([
            // TABLA PERSONAS
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['required', 'string', 'max:100'],
            'sexo' => ['required', Rule::in(['M', 'F'])],
            'tipo_documento' => ['required', 'string', 'max:20'],
            'numero_documento' => [
                'required',
                'string',
                'max:20',
                Rule::unique('personas', 'numero_documento')
            ],
            'fecha_nacimiento' => ['required', 'date', 'before:today'],
            'correo' => [
                'nullable',
                'string',
                'email',
                'max:100',
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'ciudade_id' => ['required', 'integer', 'exists:ciudades,id'],
            //TABLA PADRES
            'parentesco' => ['required', 'string', 'max:100'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);


        $persona = Persona::create([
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

        $padre = Padre::create([
            'parentesco' => $request->parentesco,
            'observacion' => $request->observacion,
            'persona_id' => $persona->id,
        ]);

        $datosPadre = [
            'id' => $padre->id,
            'nombre' => $persona->nombre,
            'apellido' => $persona->apellido,
            'numero_documento' => $persona->numero_documento 
        ];

        //devolver JSON
        if($request->wantsJson()){
            return response()->json([
                'padre' => $datosPadre,
                'message' => 'Padre creado existosamente'
            ], 201);
        }

        return redirect()->back()->with('success', 'Padre creado');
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
