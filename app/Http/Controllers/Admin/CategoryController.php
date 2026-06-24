<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // =========================
    // SHOW ALL CATEGORIES
    // =========================
    public function index()
    {
        $categories = Category::latest()->get();

        return view('admin.category.index', compact('categories'));
    }

    // =========================
    // SHOW CREATE FORM
    // =========================
    public function create()
    {
        return view('admin.category.create');
    }

    // =========================
    // STORE CATEGORY (VALIDATOR)
    // =========================
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect('/admin/categories')
            ->with('success', 'Category created successfully');
    }

    // =========================
    // SHOW EDIT FORM
    // =========================
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.edit', compact('category'));
    }

    // =========================
    // UPDATE CATEGORY (VALIDATOR)
    // =========================
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $category = Category::findOrFail($id);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect('/admin/categories')
            ->with('success', 'Category updated successfully');
    }

    // =========================
    // DELETE CATEGORY
    // =========================
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/admin/categories')
            ->with('success', 'Category deleted successfully');
    }
}
