<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Tampilkan semua menu
    public function index()
    {
        $menus = Menu::with('category')->paginate(10);
        return view('menus.index', compact('menus'));
    }

    // Form tambah menu
    public function create()
    {
        $categories = Category::all();
        return view('menus.create', compact('categories'));
    }

    // Simpan menu baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'code'        => 'nullable|unique:menus',
            'name'        => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Jika kode menu kosong, generate otomatis
        if (empty($data['code'])) {
            $lastId = \App\Models\Menu::max('id') + 1;
            $data['code'] = 'MENU-' . str_pad($lastId, 3, '0', STR_PAD_LEFT);
        }
        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menus', 'public');
        }
        Menu::create($data);
        return redirect()->route('menus.index')->with('success','Menu berhasil ditambahkan');
    }

    // Form edit menu
    public function edit(Menu $menu)
    {
        $categories = Category::all();
        return view('menus.edit', compact('menu','categories'));
    }

    // Update menu
    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'code'        => 'required|unique:menus,code,'.$menu->id,
            'name'        => 'required',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'nullable',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($menu->image) {
                \Storage::disk('public')->delete($menu->image);
            }
            $data['image'] = $request->file('image')->store('menus', 'public');
        }
        $menu->update($data);
        return redirect()->route('menus.index')->with('success','Menu berhasil diupdate');
    }

    // Hapus menu
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success','Menu berhasil dihapus');
    }
}