<?php

namespace App\Http\Controllers;

use App\Models\GameTitle; // Pastikan Model di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameTitleController extends Controller
{
    public function index()
    {
        // Mengambil semua data game
        return response()->json(GameTitle::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'genre' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048' // Batas 2MB
        ]);

        $data = $request->all();

        // Proses simpan file gambar lokal
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('games', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $game = GameTitle::create($data);
        return response()->json(['message' => 'Game title added successfully!', 'data' => $game]);
    }

    public function update(Request $request, $id)
    {
        $game = GameTitle::findOrFail($id);
        $data = $request->all();

        // Proses update gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($game->image && strpos($game->image, '/storage/') === 0) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $game->image));
            }
            $path = $request->file('image')->store('games', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $game->update($data);
        return response()->json(['message' => 'Game title updated successfully!', 'data' => $game]);
    }

    public function destroy($id)
    {
        $game = GameTitle::findOrFail($id);

        // Hapus file gambar dari server sebelum data dihapus dari database
        if ($game->image && strpos($game->image, '/storage/') === 0) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $game->image));
        }

        $game->delete();
        return response()->json(['message' => 'Game title deleted successfully!']);
    }
}
