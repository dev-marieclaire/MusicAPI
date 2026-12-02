<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function readAll()
    {
        $songs = Song::with('cantante')->get();
        return response->json($songs);
    }
    
    public function readOne(Song $song)
    {
        $song = Song::with('cantante')->find($id);
        if(!$song) return response()->json(['message' => 'Not found'], 404);
        return respose()->json($song);
    }

    public function create(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion_seg' => 'required|integer|min:0',
            'cantante_id' => 'required|exists:singers.id'
        ]);

        $song = Song::create($data);
        return response()->json($game->load('developer'), 201);
    }    

    public function update(Request $request, $id)
    {
        $song = Song::find($id);
        if (!$game) return response()->json(['message' => 'Not found'], 404);

        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'duracion_seg' => 'required|integer|min:0',
            'cantante_id' => 'required|exists:singers.id'
        ]);

        $song->update($data);
        return response()->json($game->load('developer'), 201);
    }

    public function delete($id)
    {
        $song = Song::find($id);
        if (!$song) return response()->json(['message' => 'Not found', 404]);
        $song->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
