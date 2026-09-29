<?php

namespace App\Http\Controllers;

use App\Models\Seccion;
use Illuminate\Http\Request;

class SeccionController extends Controller
{
    public function index()
    {
        return response()->json(Seccion::orderBy('nombre')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:150']);

        $seccion = Seccion::create($data);

        return response()->json($seccion, 201);
    }

    public function show(Seccion $seccion)
    {
        return response()->json($seccion->load('subsecciones'));
    }

    public function update(Request $request, Seccion $seccion)
    {
        $data = $request->validate(['nombre' => 'required|string|max:150']);

        $seccion->update($data);

        return response()->json($seccion);
    }

    public function destroy(Seccion $seccion)
    {
        $seccion->delete();

        return response()->json(['message' => 'Sección eliminada.']);
    }
}
