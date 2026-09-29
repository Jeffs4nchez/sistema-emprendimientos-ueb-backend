<?php

namespace App\Http\Controllers;

use App\Models\Subseccion;
use Illuminate\Http\Request;

class SubseccionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subseccion::with('seccion')->orderBy('nombre');

        if ($request->has('id_seccion')) {
            $query->where('id_seccion', $request->id_seccion);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'     => 'required|string|max:150',
            'id_seccion' => 'required|exists:secciones,id_seccion',
        ]);

        $subseccion = Subseccion::create($data);

        return response()->json($subseccion->load('seccion'), 201);
    }

    public function show(Subseccion $subseccion)
    {
        return response()->json($subseccion->load('seccion'));
    }

    public function update(Request $request, Subseccion $subseccion)
    {
        $data = $request->validate([
            'nombre'     => 'required|string|max:150',
            'id_seccion' => 'required|exists:secciones,id_seccion',
        ]);

        $subseccion->update($data);

        return response()->json($subseccion->load('seccion'));
    }

    public function destroy(Subseccion $subseccion)
    {
        $subseccion->delete();

        return response()->json(['message' => 'Subsección eliminada.']);
    }
}
