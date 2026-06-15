<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index()
    {
        // Menampilkan berita terbaru di urutan paling atas
        return response()->json(News::latest()->get());
    }

    public function store(Request $request)
    {
        $data = $request->except(['image_file']);

        // Proses simpan gambar lokal
        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('news', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $news = News::create($data);
        return response()->json(['message' => 'News created successfully!', 'data' => $news]);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $data = $request->except(['image_file']);

        // Proses update gambar
        if ($request->hasFile('image_file')) {
            // Hapus gambar lama jika ada
            if ($news->image && strpos($news->image, '/storage/') === 0) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $news->image));
            }
            $path = $request->file('image_file')->store('news', 'public');
            $data['image'] = '/storage/' . $path;
        }

        $news->update($data);
        return response()->json(['message' => 'News updated successfully!', 'data' => $news]);
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        // Hapus file gambar dari server
        if ($news->image && strpos($news->image, '/storage/') === 0) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $news->image));
        }

        $news->delete();
        return response()->json(['message' => 'News deleted successfully!']);
    }
}
