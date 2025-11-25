<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductsController extends Controller
{

    public function index(Request $request)
    {

        $search = $request->input('search');
        $userId = Auth::id();
        $category_id = $request->category;
        $sort_by = $request->sort_by;


        if ($search) {
            $products = Product::search($search)
                ->where('user_id', $userId)
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();
        } else {
            $query = Product::where('user_id', $userId);

            if ($category_id) {
                $query->where('category_id', $category_id);
            }

            if ($sort_by == 'price') {
                $query->orderBy('price', 'asc');
            } elseif ($sort_by == 'stock') {
                $query->orderBy('stock_quantity', 'desc');
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $products = $query->paginate(10)->withQueryString();
        }

        return view('products.index', compact('products'));
    }



    public function deleteProduct($id)
    {
        $deleted = Product::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();

        return redirect()->route('products')
            ->with('success', $deleted ? 'Product deleted successfully' : 'Product not found or not owned by you');
    }

   public function indexEditProductForm($id)
    {
        $user_id = Auth::id();
        $product = Product::where('user_id', $user_id)
            ->where('id', $id)
            ->first();

        if (!$product) {
            return redirect()->route('products')->with('error', 'Product not found ');
        }

        return view('products.form', compact('product'));
    }

    public function editProduct(Request $request, $id)
    {


        $request->validate([
            'product_name'     => 'required|string|max:100',
            'description'    => 'nullable|max:225|string',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'category' => 'required|string|max:50',
        ]);

        $category_id = Category::where(
            'category_name',
            $request->category
        )->value('id');


        $user_id = Auth::id();

        if (!$category_id) {
            $newCategory = Category::create([
                'category_name' => $request->category,
                'user_id' => $user_id,
            ]);
            $category_id = $newCategory->id;
        }

        $existingProduct = Product::where("product_name", $request->product_name)
            ->where("user_id", $user_id)
            ->first();
        if ($existingProduct) {
            return redirect()->route('product.form')->withErrors(['product_name' => 'Product with this name already exists.']);
        }
        Product::where('user_id', $user_id)
        ->where('id', $id)
        ->update([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'category_id' => $category_id,
        ]);

        return redirect()->route('products')->with('success', 'Product updated successfully');
    }

    public function indexProductForm()
    {
        return view('products.form');
    }

    public function addProduct(Request $request)
    {
        $request->validate([
            'product_name'     => 'required|string|max:100',
            'description'    => 'max:225|string',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'category' => 'required|string|max:50',
        ]);
        $user_id = Auth::id();
        $category_id = Category::where(
            'category_name',
            $request->category
        )->value('id');

        if (!$category_id) {
            $newCategory = Category::create([
                'category_name' => $request->category,
                'user_id' => $user_id,
            ]);
            $category_id = $newCategory->id;
        }

        $existingProduct = Product::where("product_name", $request->product_name)
            ->where("user_id", $user_id)
            ->first();
        if ($existingProduct) {
            return redirect()->route('product.form')->withErrors(['product_name' => 'Product with this name already exists.']);
        }
        Product::create([
            'product_name' => $request->product_name,
            'description' => $request->description,
            'price' => $request->price,
            'stock_quantity' => $request->stock_quantity,
            'category_id' => $category_id,
            'user_id' => $user_id,
        ]);
        return redirect()->route('product.form')->with('success', 'Product added successfully');
    }
}
