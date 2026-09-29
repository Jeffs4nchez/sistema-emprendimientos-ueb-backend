<?php

namespace App\Http\Controllers;

use App\Models\Emprendimiento;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class SucursalController extends Controller
{
    public function store(Request $request, Emprendimiento $emprendimiento)
    {
        $data = $request->validate([
            'nombre'    => 'nullable|string|max:150',
            'direccion' => 'nullable|string|max:255',
            'latitud'   => 'required|numeric|between:-90,90',
            'longitud'  => 'required|numeric|between:-180,180',
        ]);

        $sucursal = $emprendimiento->sucursales()->create($data);

        return response()->json($sucursal, 201);
    }

    public function update(Request $request, Emprendimiento $emprendimiento, Sucursal $sucursal)
    {
        $data = $request->validate([
            'nombre'    => 'nullable|string|max:150',
            'direccion' => 'nullable|string|max:255',
            'latitud'   => 'required|numeric|between:-90,90',
            'longitud'  => 'required|numeric|between:-180,180',
        ]);

        $sucursal->update($data);

        return response()->json($sucursal);
    }

    public function destroy(Emprendimiento $emprendimiento, Sucursal $sucursal)
    {
        $sucursal->delete();

        return response()->json(['message' => 'Sucursal eliminada.']);
    }
}
