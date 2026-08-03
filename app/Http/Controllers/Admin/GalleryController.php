<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{

    public function index()
    {
        $galleries = Gallery::latest()->paginate(10);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'foto' => 'required|image',
            'tanggal' => 'required|date',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('galleries', 'public');
            $validated['foto'] = $path;
        }

        Gallery::create($validated);
        return redirect()->route('galleries.index')->with('success', 'Data created.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'tanggal' => 'required|date',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('galleries', 'public');
            $validated['foto'] = $path;
        }

        $gallery->update($validated);
        return redirect()->route('galleries.index')->with('success', 'Data updated.');
    }

    public function destroy(Gallery $gallery)
    {
        $gallery->delete();
        return redirect()->route('galleries.index')->with('success', 'Data deleted.');
    }
}
