<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create() {
        return view('categories.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|unique:categories',
            'slug' => 'nullable|unique:categories',
        ]);
        // Jika slug kosong, buat otomatis dari nama
        if (empty($data['slug'])) {
            $data['slug'] = \Str::slug($data['name']);
        }
        Category::create($data);
        return redirect()->route('categories.index')->with('success','Kategori ditambahkan');
    }

    public function edit(Category $category) {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category) {
        $data = $request->validate([
            'name' => 'required|unique:categories,name,'.$category->id,
            'slug' => 'required|unique:categories,slug,'.$category->id,
        ]);
        $category->update($data);
        return redirect()->route('categories.index')->with('success','Kategori diupdate');
    }

    public function destroy(Category $category) {
        $category->delete();
        return redirect()->route('categories.index')->with('success','Kategori dihapus');
    }
}