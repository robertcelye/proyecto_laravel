<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use Illuminate\Http\Request;

class BoletoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // ver todos los boletos
        $boletos = Boleto::all();

        return response()->json($boletos);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // crear un boleto
        return view('boletos.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validar los datos del boleto
        $request->validate([
            'codigo_boleto' => 'required|unique:boletos,codigo_boleto',
            'pasajero' => 'required|string|max:255',
            'origen' => 'required|string|max:255',
            'destino' => 'required|string|max:255',
            'fecha_viaje' => 'required|date',
            'precio' => 'required|numeric|min:0',
        ]);

        // crear el boleto
        $boleto = Boleto::create($request->all());

        return response()->json($boleto, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Boleto $boleto)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Boleto $boleto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Boleto $boleto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Boleto $boleto)
    {
        //
    }
}
