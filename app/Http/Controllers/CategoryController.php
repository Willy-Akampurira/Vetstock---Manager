<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories with search and pagination.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));
        $categories = Category::query()
            ->when($q, fn($query) =>
                $query->search($q)
                      ->orWhere('description', 'like', "%{$q}%")
            )
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('inventory.categories.index', compact('categories', 'q'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create()
    {
        return view('inventory.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create($data);

        return redirect()->route('inventory.categories')
            ->with('status', 'Category created successfully.');
    }

    /**
     * Display the specified category.
     */
    public function show(Category $category)
    {
        return view('inventory.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category)
    {
        return view('inventory.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($data);

        return redirect()->route('inventory.categories')
            ->with('status', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->drugs()->exists()) {
            return back()->with('error', 'Cannot delete: category has linked drugs.');
        }

        $category->delete();

        return redirect()->route('inventory.categories')
            ->with('status', 'Category deleted successfully.');
    }
}
