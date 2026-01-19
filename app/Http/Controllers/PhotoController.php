<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    //
    public function index(Request $request)
    {
        // Set locale dari query parameter
        if ($request->has('lang')) {
            session(['locale' => $request->lang]);
        }

        app()->setLocale(session('locale', 'en'));

        $photos = Photo::all();

        return view('photos.index', compact('photos'));
    }

    public function create()
    {
        return view('photos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image',
        ]);

        $path = $request->file('image');
        $filename = time().'_'.$path->getClientOriginalName();

        $path->move(public_path('gambar'), $filename);
        Photo::create([
            'title' => $request->title,
            'image_path' => $filename,
        ]);

        return redirect()->route('photos.index');
    }
}
