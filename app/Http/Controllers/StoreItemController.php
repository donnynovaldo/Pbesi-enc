<?php

namespace App\Http\Controllers;

use App\Models\StoreItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreItemController extends Controller
{
    public function index()
    {
        return response()->json(StoreItem::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|integer',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('store', 'public');
            $data['img'] = '/storage/' . $path;
        }

        $item = StoreItem::create($data);
        return response()->json(['message' => 'Produk ditambahkan!', 'data' => $item]);
    }

    public function update(Request $request, $id)
    {
        $item = StoreItem::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('img')) {
            if ($item->img) {
                $oldPath = str_replace('/storage/', '', $item->img);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('img')->store('store', 'public');
            $data['img'] = '/storage/' . $path;
        }

        $item->update($data);
        return response()->json(['message' => 'Produk diupdate!', 'data' => $item]);
    }

    public function destroy($id)
    {
        $item = StoreItem::findOrFail($id);
        if ($item->img) {
            $oldPath = str_replace('/storage/', '', $item->img);
            Storage::disk('public')->delete($oldPath);
        }
        $item->delete();
        return response()->json(['message' => 'Produk dihapus!']);
    }
}
