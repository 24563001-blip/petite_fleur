<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('menus')->latest()->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        abort_unless(auth()->user()->is_admin, 403);
        return view('categories.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->is_admin, 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($data);

        return redirect()->route('categories.index')->with('success', 'Kategori ditambahkan');
    }

    public function edit(Category $category)
    {
        abort_unless(auth()->user()->is_admin, 403);
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        abort_unless(auth()->user()->is_admin, 403);

        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Kategori diupdate');
    }

    public function destroy(Category $category)
    {
        abort_unless(auth()->user()->is_admin, 403);
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori dihapus');
    }
}