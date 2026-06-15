<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index()
    {
        return response()->json(Player::latest()->get());
    }

    public function show($id)
    {
        return response()->json(Player::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // Handle Upload Gambar
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('players', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $player = Player::create($data);

        return response()->json([
            'message' => 'Player berhasil dibuat!',
            'data' => $player
        ]);
    }

    public function update(Request $request, $id)
    {
        $player = Player::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image_file')) {
            // Hapus foto lama
            if ($player->image) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $player->image));
            }
            $path = $request->file('image_file')->store('players', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $player->update($data);

        return response()->json([
            'message' => 'Player berhasil diupdate!',
            'data' => $player
        ]);
    }

    public function destroy($id)
    {
        $player = Player::findOrFail($id);
        if ($player->image) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $player->image));
        }
        $player->delete();
        return response()->json(['message' => 'Player dihapus!']);
    }
}
