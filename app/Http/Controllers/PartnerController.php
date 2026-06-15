<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index()
    {
        return response()->json(Partner::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
            'abbr' => 'nullable|string|max:10',
            'category' => 'nullable|string',
            'tier' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048' // Validasi gambar
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('partners', 'public');
            $data['logo'] = '/storage/' . $path;
        }

        $partner = Partner::create($data);
        return response()->json(['message' => 'Partner ditambahkan!', 'data' => $partner]);
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($partner->logo) {
                $oldPath = str_replace('/storage/', '', $partner->logo);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('logo')->store('partners', 'public');
            $data['logo'] = '/storage/' . $path;
        }

        $partner->update($data);
        return response()->json(['message' => 'Partner diupdate!', 'data' => $partner]);
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        // Hapus file gambar saat data dihapus
        if ($partner->logo) {
            $oldPath = str_replace('/storage/', '', $partner->logo);
            Storage::disk('public')->delete($oldPath);
        }
        $partner->delete();
        return response()->json(['message' => 'Partner dihapus!']);
    }
}
