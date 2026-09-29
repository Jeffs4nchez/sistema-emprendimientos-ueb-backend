<?php

namespace App\Http\Controllers;

use App\Models\Propietario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PropietarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Propietario::orderBy('apellidos')->orderBy('nombres');

        if ($request->filled('buscar')) {
            $buscar = '%' . $request->buscar . '%';
            $query->where(fn ($q) => $q
                ->where('nombres', 'ilike', $buscar)
                ->orWhere('apellidos', 'ilike', $buscar)
                ->orWhere('identificacion', 'ilike', $buscar));
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $propietario = Propietario::create($this->validar($request));

        return response()->json($propietario, 201);
    }

    public function show(Propietario $propietario)
    {
        return response()->json($propietario->load('emprendimientos'));
    }

    public function update(Request $request, Propietario $propietario)
    {
        $propietario->update($this->validar($request, $propietario));

        return response()->json($propietario);
    }

    public function destroy(Propietario $propietario)
    {
        $propietario->delete();

        return response()->json(['message' => 'Propietario eliminado.']);
    }

    private function validar(Request $request, ?Propietario $propietario = null): array
    {
        return $request->validate([
            'nombres'        => 'required|string|max:100',
            'apellidos'      => 'required|string|max:100',
            'genero'         => 'nullable|in:masculino,femenino,otro',
            'identificacion' => ['nullable', 'string', 'max:13',
                Rule::unique('propietarios', 'identificacion')->ignore($propietario?->id_propietario, 'id_propietario')],
            'celular'        => 'nullable|string|max:15',
            'correo'         => 'nullable|email|max:150',
        ]);
    }
}
