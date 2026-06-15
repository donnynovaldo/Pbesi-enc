<?php

namespace App\Http\Controllers;

use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroBannerController extends Controller
{
    public function index()
    {
        $hero = HeroBanner::first();

        if (!$hero) {
            $hero = HeroBanner::create([]);
        }

        return response()->json($hero);
    }

    public function update(Request $request)
    {
        $hero = HeroBanner::first();
        $data = $request->except('backgroundImage'); // Ambil semua data KECUALI file gambar dulu

        // Proses jika ada upload gambar baru
        if ($request->hasFile('backgroundImage')) {
            // Hapus gambar lama jika ada dan formatnya path lokal (/storage/...)
            if ($hero && $hero->backgroundImage && strpos($hero->backgroundImage, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $hero->backgroundImage);
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan gambar baru
            $path = $request->file('backgroundImage')->store('hero', 'public');
            $data['backgroundImage'] = '/storage/' . $path;
        }

        if (!$hero) {
            $hero = HeroBanner::create($data);
        } else {
            $hero->update($data);
        }

        return response()->json(['message' => 'Hero Banner successfully updated!', 'data' => $hero]);
    }
}
