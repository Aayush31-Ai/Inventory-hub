<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoriresController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id();
        $search = $request->input('search');
        if ($search) {
            $categories = Category::search($search)
                ->where('user_id', $user_id)
                ->orderBy('created_at', 'desc')
                ->paginate(6)
                ->withQueryString();
        } else {
            $categories = Category::where('user_id', $user_id)
                ->orderBy('created_at', 'desc')
                ->paginate(6);
        }
        return view('categories.index', compact('categories'));
    }

    public function indexCategoryForm()
    {
        return view('categories.form');
    }

    public function addCategory(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $existCategory = Category::where('user_id', Auth::id())
            ->where('category_name', $request->category_name)
            ->first();
        if ($existCategory) {
            return redirect()->route('categories')->with('category_name', 'Category with this name already exists');
        }

        Category::create([
            'category_name' => $request->category_name,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('category.form')->with('success', 'Category added successfully');
    }
    public function deleteCategory($id)
    {
        $deleted = Category::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return redirect()->route('categories')
            ->with('success', $deleted ? 'Category deleted successfully' : 'Category not found or not owned by you');
    }
    public function indexEditCategoryForm($id)
    {
        $user_id = Auth::id();
        $category = Category::where('user_id', $user_id)
            ->where('id', $id)
            ->first();

        if (!$category) {
            return redirect()->route('categories')->with('error', 'Category not found ');
        }

        return view('categories.form', compact('category'));
    }

    public function editCategory(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

          $existCategory = Category::where('user_id', Auth::id())
            ->where('category_name', $request->category_name)
            ->first();

           if ($existCategory) {
            return redirect()->route('categories')->with('category_name', 'Category with this name already exists');
        }

        Category::where('user_id', Auth::id())
            ->where('id', $id)
            ->update([
                'category_name' => $request->category_name,
            ]);
                    return redirect()->route('categories')->with('success', 'Category updated successfully');
    }
}
