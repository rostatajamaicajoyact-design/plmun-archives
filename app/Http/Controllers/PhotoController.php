<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::latest()->get();

        return view('photos.index', compact('photos'));
    }

    public function create()
    {
        return view('photos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event' => 'required|string|max:255',
            'school_year' => 'required|string|max:50',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $data['image'] = $request->file('image')
            ->store('photos', 'public');

        Photo::create($data);

        return redirect()->route('photos.index')
            ->with('success', 'Photo uploaded successfully!');
    }

    public function edit(Photo $photo)
    {
        return view('photos.edit', compact('photo'));
    }

    public function update(Request $request, Photo $photo)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event' => 'required|string|max:255',
            'school_year' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('image')) {
            if ($photo->image) {
                Storage::disk('public')->delete($photo->image);
            }

            $data['image'] = $request->file('image')
                ->store('photos', 'public');
        }

        $photo->update($data);

        return redirect()->route('photos.index')
            ->with('success', 'Photo updated successfully!');
    }

    public function destroy(Photo $photo)
    {
        if ($photo->image) {
            Storage::disk('public')->delete($photo->image);
        }

        $photo->delete();

        return redirect()->route('photos.index')
            ->with('success', 'Photo deleted successfully!');
    }
}