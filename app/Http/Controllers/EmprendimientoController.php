<?php

namespace App\Http\Controllers;

use App\Models\Emprendimiento;
use Illuminate\Http\Request;

class EmprendimientoController extends Controller
{
    public function index(Request $request)
    {
        $query = Emprendimiento::with(['parroquia.canton', 'subseccion.seccion', 'imagenes', 'sucursales'])
            ->where('activo', true);

        if ($request->has('id_parroquia')) {
            $query->where('id_parroquia', $request->id_parroquia);
        }

        if ($request->has('id_subseccion')) {
            $query->where('id_subseccion', $request->id_subseccion);
        }

        if ($request->has('buscar')) {
            $query->where('nombre', 'ilike', '%' . $request->buscar . '%');
        }

        return response()->json($query->orderBy('nombre')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:150',
            'biografia'     => 'nullable|string',
            'activo'        => 'boolean',
            'id_parroquia'  => 'required|exists:parroquias,id_parroquia',
            'id_subseccion' => 'required|exists:subsecciones,id_subseccion',
        ]);

        $emprendimiento = Emprendimiento::create($data);

        return response()->json($emprendimiento->load(['parroquia.canton', 'subseccion.seccion']), 201);
    }

    public function show(Emprendimiento $emprendimiento)
    {
        return response()->json(
            $emprendimiento->load(['parroquia.canton', 'subseccion.seccion', 'imagenes', 'sucursales', 'anuncios.imagenes', 'anuncios.likes'])
        );
    }

    public function update(Request $request, Emprendimiento $emprendimiento)
    {
        $data = $request->validate([
            'nombre'        => 'required|string|max:150',
            'biografia'     => 'nullable|string',
            'activo'        => 'boolean',
            'id_parroquia'  => 'required|exists:parroquias,id_parroquia',
            'id_subseccion' => 'required|exists:subsecciones,id_subseccion',
        ]);

        $emprendimiento->update($data);

        return response()->json($emprendimiento->load(['parroquia.canton', 'subseccion.seccion']));
    }

    public function destroy(Emprendimiento $emprendimiento)
    {
        $emprendimiento->delete();

        return response()->json(['message' => 'Emprendimiento eliminado.']);
    }
}
