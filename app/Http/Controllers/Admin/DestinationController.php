<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DestinationController extends Controller
{
    
    public function index()
    {
        
        $destinations = Destination::with('category')->latest()->paginate(10);
        return view('admin.destinations.index', compact('destinations'));
    }

    
    public function create()
    {
        
        $categories = Category::where('type', 'destination')->get();
        return view('admin.destinations.create', compact('categories'));
    }

    
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255|unique:destinations,name',
            'description'  => 'required|string',
            'location'     => 'required|string|max:255',
            'ticket_price' => 'required|numeric|min:0',
            'image'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

       
        $validatedData['slug'] = Str::slug($request->name);

       
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('destinations', 'public');
            $validatedData['image'] = $path;
        }

        Destination::create($validatedData);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata baru berhasil ditambahkan!');
    }

    
    public function edit($id)
    {
        $destination = Destination::findOrFail($id);
        $categories = Category::where('type', 'destination')->get();
        
        return view('admin.destinations.edit', compact('destination', 'categories'));
    }
public function category($slug)
{
    
    $category = \App\Models\Category::where('slug', $slug)->firstOrFail();

    $destinations = Destination::with('category')->where('category_id', $category->id)->get();

    
    return view('frontend.destinations.category', compact('destinations', 'slug', 'category'));
}

    
    public function update(Request $request, $id)
    {
        $destination = Destination::findOrFail($id);

        $validatedData = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'name'         => 'required|string|max:255|unique:destinations,name,' . $destination->id,
            'description'  => 'required|string',
            'location'     => 'required|string|max:255',
            'ticket_price' => 'required|numeric|min:0',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

        $validatedData['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            
            if ($destination->image && Storage::disk('public')->exists($destination->image)) {
                Storage::disk('public')->delete($destination->image);
            }

            
            $path = $request->file('image')->store('destinations', 'public');
            $validatedData['image'] = $path;
        }

        $destination->update($validatedData);

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Data destinasi berhasil diperbarui!');
    }

    
    public function destroy($id)
    {
        $destination = Destination::findOrFail($id);

        if ($destination->image && Storage::disk('public')->exists($destination->image)) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return redirect()
            ->route('admin.destinations.index')
            ->with('success', 'Destinasi sukses dihapus permanen!');
    }
}