<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['skills', 'offers'])->orderBy('name')->get();

        return view('admin.categories', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());

        return to_route('admin.categories')->with('success', 'Catégorie ajoutée.');
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return to_route('admin.categories')->with('success', 'Catégorie modifiée.');
    }

    // Les compétences de la catégorie ne sont pas supprimées (nullOnDelete dans la migration)
    public function destroy(Category $category)
    {
        $category->delete();

        return to_route('admin.categories')->with('success', 'Catégorie supprimée.');
    }
}
