<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return view('manage.categories', ['categories' => Category::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|string|max:255|unique:categories']));

        return redirect()->route('manage.categories')->with('success', 'Category created.');
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories')->ignore($category)],
        ]));

        return redirect()->route('manage.categories')->with('success', 'Category updated.');
    }
}
