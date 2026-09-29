<?php

namespace App\Http\Controllers;

use App\Models\Canton;
use Illuminate\Http\Request;

class CantonController extends Controller
{
    public function index()
    {
        return response()->json(Canton::orderBy('nombre')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nombre' => 'required|string|max:100']);

        $canton = Canton::create($data);

        return response()->json($canton, 201);
    }

    public function show(Canton $canton)
    {
        return response()->json($canton->load('parroquias'));
    }

    public function update(Request $request, Canton $canton)
    {
        $data = $request->validate(['nombre' => 'required|string|max:100']);

        $canton->update($data);

        return response()->json($canton);
    }

    public function destroy(Canton $canton)
    {
        $canton->delete();

        return response()->json(['message' => 'Cantón eliminado.']);
    }
}
