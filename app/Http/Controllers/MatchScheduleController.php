<?php

namespace App\Http\Controllers;

use App\Models\MatchSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MatchScheduleController extends Controller
{
    public function index()
    {
        return response()->json(MatchSchedule::orderBy('date', 'asc')->orderBy('time', 'asc')->get());
    }

    public function show($id)
    {
        try {
            $match = MatchSchedule::find($id);
            if (!$match) {
                return response()->json(['message' => 'Pertandingan tidak ditemukan'], 404);
            }
            return response()->json($match);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'team1' => 'required|string',
            'team2' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|string',
            'stage' => 'required|string',
            'status' => 'required|string',
            'logo1' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'logo2' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $data = $request->all();

        // Proses simpan gambar
        if ($request->hasFile('logo1')) {
            $path1 = $request->file('logo1')->store('matches', 'public');
            $data['logo1'] = '/storage/' . $path1;
        }
        if ($request->hasFile('logo2')) {
            $path2 = $request->file('logo2')->store('matches', 'public');
            $data['logo2'] = '/storage/' . $path2;
        }

        $match = MatchSchedule::create($data);
        return response()->json(['message' => 'Jadwal berhasil ditambahkan!', 'data' => $match]);
    }

    public function update(Request $request, $id)
    {
        $match = MatchSchedule::findOrFail($id);
        $data = $request->all();

        // Proses update gambar (menghapus yang lama jika ada)
        if ($request->hasFile('logo1')) {
            if ($match->logo1) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $match->logo1));
            }
            $path1 = $request->file('logo1')->store('matches', 'public');
            $data['logo1'] = '/storage/' . $path1;
        }

        if ($request->hasFile('logo2')) {
            if ($match->logo2) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $match->logo2));
            }
            $path2 = $request->file('logo2')->store('matches', 'public');
            $data['logo2'] = '/storage/' . $path2;
        }

        $match->update($data);
        return response()->json(['message' => 'Jadwal berhasil diupdate!', 'data' => $match]);
    }

    public function destroy($id)
    {
        $match = MatchSchedule::findOrFail($id);

        // Hapus file gambar jika match dihapus
        if ($match->logo1) Storage::disk('public')->delete(str_replace('/storage/', '', $match->logo1));
        if ($match->logo2) Storage::disk('public')->delete(str_replace('/storage/', '', $match->logo2));

        $match->delete();
        return response()->json(['message' => 'Jadwal dihapus!']);
    }
}
