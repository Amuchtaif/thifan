<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;

class TestimonialController extends Controller
{

    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'foto' => 'required|image',
            'jabatan' => 'required',
            'isi' => 'required',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('testimonials', 'public');
            $validated['foto'] = $path;
        }

        Testimonial::create($validated);
        return redirect()->route('testimonials.index')->with('success', 'Data created.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'isi' => 'required',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('testimonials', 'public');
            $validated['foto'] = $path;
        }

        $testimonial->update($validated);
        return redirect()->route('testimonials.index')->with('success', 'Data updated.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('testimonials.index')->with('success', 'Data deleted.');
    }
}
