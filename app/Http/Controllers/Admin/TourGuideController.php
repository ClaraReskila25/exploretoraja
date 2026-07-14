<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TourGuideController extends Controller
{
    public function index()
    {
        $tourGuides = TourGuide::latest()->paginate(10);
        return view('admin.tourGuides.index', compact('tourGuides'));
    }

    public function create()
    {
        return view('admin.tourGuides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'age'           => 'required|numeric|min:17',
            'gender'        => 'required|string',
            'origin'        => 'required|string|max:255',
            'languages'     => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'required|email|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'image'         => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'bio'           => 'required|string',
        ]);

        $imagePath = $request->file('image')->store('tourGuides', 'public');

        TourGuide::create([
            'name'          => $request->name,
            'age'           => $request->age,
            'gender'        => $request->gender,
            'origin'        => $request->origin,
            'languages'     => $request->languages,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'price_per_day' => $request->price_per_day,
            'image'         => $imagePath,
            'bio'           => $request->bio,
        ]);

        return redirect()->route('admin.tourGuides.index')->with('success', 'Data pemandu wisata berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tourGuide = TourGuide::findOrFail($id);
        return view('admin.tourGuides.edit', compact('tourGuide'));
    }

    public function update(Request $request, $id)
    {
        $tourGuide = TourGuide::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'age'           => 'required|numeric|min:17',
            'gender'        => 'required|string',
            'origin'        => 'required|string|max:255',
            'languages'     => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'email'         => 'required|email|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bio'           => 'required|string',
        ]);

        $data = [
            'name'          => $request->name,
            'age'           => $request->age,
            'gender'        => $request->gender,
            'origin'        => $request->origin,
            'languages'     => $request->languages,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'price_per_day' => $request->price_per_day,
            'bio'           => $request->bio,
        ];

        if ($request->hasFile('image')) {
            if ($tourGuide->image) {
                Storage::disk('public')->delete($tourGuide->image);
            }
            $data['image'] = $request->file('image')->store('tourGuides', 'public');
        }

        $tourGuide->update($data);

        return redirect()->route('admin.tourGuides.index')->with('success', 'Profil pemandu wisata berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tourGuide = TourGuide::findOrFail($id);
        if ($tourGuide->image) {
            Storage::disk('public')->delete($tourGuide->image);
        }
        $tourGuide->delete();

        return redirect()->route('admin.tourGuides.index')->with('success', 'Data pemandu wisata berhasil dihapus!');
    }
}