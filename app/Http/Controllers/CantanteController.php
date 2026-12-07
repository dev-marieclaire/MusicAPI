<?php

namespace App\Http\Controllers;

use App\Models\Cantante;
use Illuminate\Http\Request;

class CantanteController extends Controller
{
    public function readAll()
    {
        $cantantes = Cantante::all();
        return response()->json($cantantes);
    }

    public function readOne($id)
    {
        $cantante = Cantante::find($id);
        if (!$cantante) return response()->json(['message' => 'Not found'], 404);
        return response()->json($cantante);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'nombre_artistico' => 'required|string|max:255|unique:singers,nombre_artistico',
            'fecha_nacimiento' => 'required'
        ]);

        $cantante = Cantante::create($data);
        return response()->json($cantante, 201);
    }

    public function update(Request $request, $id)
    {
        $cantante = Cantante::find($id);
        if (!$cantante) return response()->json(['message' => 'Not found'], 404);

        $data = $request->validate([
            'nombre_artistico' => 'required|string|max:255',
            'fecha_nacimiento' => 'required'
        ]);

        $cantante->update($data);
        return response()->json($cantante);
    }

    public function delete($id)
    {
        $cantante = Cantante::find($id);
        if (!$cantante) return response()->json(['message' => 'Not found'], 404);
        $cantante->delete();
        return response()->json(['message' => 'Soft deleted']);
    }

    public function toggleActive($id)
    {
        $singer = Cantante::find($id);

        if (!$singer) {
            return response()->json([
                'mensaje' => 'Cantante no encontrado'
            ], 404);
        }

        $singer->update([
            'activo' => !$singer->activo
        ]);

        return response()->json([
            'mensaje' => $singer->activo
                ? 'Cantante activado correctamente'
                : 'Cantante desactivado correctamente',
            'singer' => $singer
        ], 200);
    }
}
