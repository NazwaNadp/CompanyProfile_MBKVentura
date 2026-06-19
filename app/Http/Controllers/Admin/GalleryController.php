<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::latest();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        $galleries = $query->paginate(12)->withQueryString();
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(GalleryRequest $request)
    {
        $data = $request->validated();
        $file = $request->file('image');
        $name = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/gallery'), $name);
        $data['image'] = $name;
        Gallery::create($data);
        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil diunggah.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(GalleryRequest $request, Gallery $gallery)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $old = public_path('uploads/gallery/'.$gallery->image);
            if (file_exists($old)) unlink($old);
            $file = $request->file('image');
            $name = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads/gallery'), $name);
            $data['image'] = $name;
        }
        $gallery->update($data);
        return redirect()->route('admin.gallery.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $path = public_path('uploads/gallery/'.$gallery->image);
        if (file_exists($path)) unlink($path);
        $gallery->delete();
        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil dihapus.');
    }
}
