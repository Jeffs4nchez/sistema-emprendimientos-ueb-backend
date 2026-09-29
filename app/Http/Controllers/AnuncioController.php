<?php

namespace App\Http\Controllers;

use App\Models\Anuncio;
use App\Models\Emprendimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnuncioController extends Controller
{
    public function index(Emprendimiento $emprendimiento)
    {
        return response()->json(
            $emprendimiento->anuncios()->with(['imagenes', 'likes'])->latest()->get()
        );
    }

    public function store(Request $request, Emprendimiento $emprendimiento)
    {
        $data = $request->validate([
            'contenido' => 'required|string',
        ]);

        $anuncio = $emprendimiento->anuncios()->create([...$data, 'id_usuario' => $request->user()->id]);

        return response()->json($anuncio->load('imagenes'), 201);
    }

    public function update(Request $request, Emprendimiento $emprendimiento, Anuncio $anuncio)
    {
        $data = $request->validate([
            'contenido' => 'required|string',
        ]);

        $anuncio->update($data);

        return response()->json($anuncio);
    }

    public function destroy(Emprendimiento $emprendimiento, Anuncio $anuncio)
    {
        $rutas = $anuncio->imagenes()->pluck('ruta')->all();
        $anuncio->delete();
        Storage::disk('public')->delete($rutas);

        return response()->json(['message' => 'Anuncio eliminado.']);
    }
}
