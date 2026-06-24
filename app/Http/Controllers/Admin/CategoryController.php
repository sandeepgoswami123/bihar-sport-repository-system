<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuthService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.categories.create');
    }

    public function create()
    {
        $categories = [
            'Senior' => 'Senior',
            'Junior' => 'Junior',
            'Sub-Junior' => 'Sub-Junior',
            'Youth' => 'Youth',
            'Open' => 'Open'
        ];
        
        $query = Category::with('stateAdmin');
        if (AuthService::isStateAdmin()) {
            $query->where('state_admin_id', AuthService::user()->id);
        }
        $existingCategories = $query->orderBy('created_at', 'desc')->get();
        
        return view('admin.categories.create', compact('categories', 'existingCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'age_category_id' => 'required|string',
            'name' => 'required|string|max:255',
        ]);

        $data = $request->only(['age_category_id', 'name']);
        $data['state_admin_id'] = AuthService::user()->id;

        Category::create($data);

        return redirect()->route('admin.categories.create')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $category->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }
        
        $categories = [
            'Senior' => 'Senior',
            'Junior' => 'Junior',
            'Sub-Junior' => 'Sub-Junior',
            'Youth' => 'Youth',
            'Open' => 'Open'
        ];
        return view('admin.categories.edit', compact('category', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $category->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $request->validate([
            'age_category_id' => 'required|string',
            'name' => 'required|string|max:255',
        ]);

        $data = $request->only(['age_category_id', 'name']);
        $category->update($data);

        return redirect()->route('admin.categories.create')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        if (AuthService::isStateAdmin() && $category->state_admin_id != AuthService::user()->id) {
            abort(403, 'Unauthorized access');
        }

        $category->delete();

        return response()->json(['success' => true, 'message' => 'Category deleted successfully.']);
    }
}
