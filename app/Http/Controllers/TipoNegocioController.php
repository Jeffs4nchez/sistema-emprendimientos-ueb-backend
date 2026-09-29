<?php

namespace App\Http\Controllers;

use App\Models\TipoNegocio;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TipoNegocioController extends Controller
{
    public function index()
    {
        return response()->json(TipoNegocio::orderBy('nombre')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'      => 'required|string|max:100|unique:tipos_negocio,nombre',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $tipo = TipoNegocio::create($data);

        return response()->json($tipo, 201);
    }

    public function show(TipoNegocio $tipoNegocio)
    {
        return response()->json($tipoNegocio);
    }

    public function update(Request $request, TipoNegocio $tipoNegocio)
    {
        $data = $request->validate([
            'nombre'      => ['required', 'string', 'max:100',
                Rule::unique('tipos_negocio', 'nombre')->ignore($tipoNegocio->id_tipo_negocio, 'id_tipo_negocio')],
            'descripcion' => 'nullable|string|max:255',
        ]);

        $tipoNegocio->update($data);

        return response()->json($tipoNegocio);
    }

    public function destroy(TipoNegocio $tipoNegocio)
    {
        $tipoNegocio->delete();

        return response()->json(['message' => 'Tipo de negocio eliminado.']);
    }
}
