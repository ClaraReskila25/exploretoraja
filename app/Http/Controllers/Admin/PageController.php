<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug',
            'content' => 'required',
        ]);

        Page::create($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

   
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        
        $content = $request->input('content', []);

        
        $fileFields = [
            'hero_banner', 'about_banner', 'map_image', 
            'team_1_image', 'team_2_image', 'team_3_image', 'team_4_image'
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
               
                if (isset($content[$field]) && Storage::disk('public')->exists($content[$field])) {
                    Storage::disk('public')->delete($content[$field]);
                } 
                
                elseif ($field === 'hero_banner' && $page->banner && Storage::disk('public')->exists($page->banner)) {
                    Storage::disk('public')->delete($page->banner);
                }
                
                $content[$field] = $request->file($field)->store('pages/' . $page->slug, 'public');
            }
        }

       
        $page->update([
            'title' => $request->title,
            'content' => $content, 
        ]);

        return redirect()->route('admin.pages.index')
                         ->with('success', "Konten halaman {$page->title} berhasil diperbarui!");
    }

    
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        
        if ($page->banner) {
            Storage::disk('public')->delete($page->banner);
        }

        if (is_array($page->content)) {
            foreach ($page->content as $key => $value) {
                if (is_string($value) && str_contains($value, '/')) {
                    if (Storage::disk('public')->exists($value)) {
                        Storage::disk('public')->delete($value);
                    }
                }
            }
        }
        
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Halaman berhasil dihapus!');
    }
}