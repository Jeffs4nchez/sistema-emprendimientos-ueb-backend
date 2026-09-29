<?php

namespace App\Http\Controllers;

use App\Models\Emprendimiento;
use App\Models\EmprendimientoImagen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmprendimientoImagenController extends Controller
{
    public function store(Request $request, Emprendimiento $emprendimiento)
    {
        $request->validate([
            'imagen' => 'required|image|max:5120',
        ]);

        $ruta = $request->file('imagen')->store('emprendimientos', 'public');

        $imagen = $emprendimiento->imagenes()->create([
            'ruta'  => $ruta,
            'orden' => $emprendimiento->imagenes()->count(),
        ]);

        return response()->json($imagen, 201);
    }

    public function destroy(Emprendimiento $emprendimiento, EmprendimientoImagen $imagen)
    {
        Storage::disk('public')->delete($imagen->ruta);
        $imagen->delete();

        return response()->json(['message' => 'Imagen eliminada.']);
    }
}
