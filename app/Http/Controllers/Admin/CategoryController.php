<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category; 
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

   
    public function create()
    {
        return view('admin.categories.create');
    }

   
    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name',
            'type'  => 'required|in:destination,blog',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', 
        ]);

        
        $validatedData['slug'] = Str::slug($request->name);

        
        if ($request->hasFile('image')) {
            
            $path = $request->file('image')->store('categories', 'public');
            $validatedData['image'] = $path;
        }

        
        Category::create($validatedData);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category baru berhasil dibuat!');
    }

 
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }


    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

       
        $validatedData = $request->validate([
            'name'  => 'required|string|max:255|unique:categories,name,' . $category->id,
            'type'  => 'required|in:destination,blog',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

       

        if ($request->hasFile('image')) {
            
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $path = $request->file('image')->store('categories', 'public');
            $validatedData['image'] = $path;
        }

       
        $category->update($validatedData);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Data Kategori berhasil diperbarui!');
    }

 
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

       
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori sukses dihapus permanen!');
    }
}