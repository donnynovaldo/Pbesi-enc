<?php

namespace App\Http\Controllers;

use App\Models\Standing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StandingController extends Controller
{
    public function index()
    {
        return response()->json(Standing::orderBy('group', 'asc')->orderBy('rank', 'asc')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'rank' => 'required|numeric',
            'team' => 'required|string',
            'group' => 'required|string',
            'played' => 'required|numeric',
            'wins' => 'required|numeric',
            'losses' => 'required|numeric',
            'points' => 'required|numeric',
            'status' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048' // Validasi logo
        ]);

        $data = $request->all();

        // Proses simpan gambar
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('standings', 'public');
            $data['logo'] = '/storage/' . $path;
        }

        $standing = Standing::create($data);
        return response()->json(['message' => 'Tim ditambahkan ke klasemen!', 'data' => $standing]);
    }

    public function update(Request $request, $id)
    {
        $standing = Standing::findOrFail($id);
        $data = $request->all();

        // Proses update gambar
        if ($request->hasFile('logo')) {
            if ($standing->logo) {
                $oldPath = str_replace('/storage/', '', $standing->logo);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('logo')->store('standings', 'public');
            $data['logo'] = '/storage/' . $path;
        }

        $standing->update($data);
        return response()->json(['message' => 'Klasemen berhasil diupdate!', 'data' => $standing]);
    }

    public function destroy($id)
    {
        $standing = Standing::findOrFail($id);

        // Hapus file gambar jika data tim dihapus
        if ($standing->logo) {
            $oldPath = str_replace('/storage/', '', $standing->logo);
            Storage::disk('public')->delete($oldPath);
        }

        $standing->delete();
        return response()->json(['message' => 'Tim dihapus dari klasemen!']);
    }
}
