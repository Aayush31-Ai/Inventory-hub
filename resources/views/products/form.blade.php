@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
<div class="max-w-7xl mx-auto h-screen flex flex-col">
    <div class="mb-6 text-sm text-gray-600">
        <a href="#" class="text-amber-600">Products</a> / <span class="text-gray-500">Add New Product</span>
    </div>

    @if(session('success'))
        <div id="success-alert" role="alert" class="mb-4 p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 flex justify-between items-start">
            <div>
                <div class="font-semibold">Success</div>
                <div class="text-sm mt-1">{{ session('success') }}</div>
            </div>
            <button type="button" aria-label="Dismiss" onclick="document.getElementById('success-alert')?.remove()" class="ml-4 text-emerald-600 hover:text-emerald-800">&times;</button>
        </div>
    @endif

    <h2 class="text-3xl font-extrabold mb-6">Add New Product</h2>

    <form action="{{isset($product) ? route('edit.product',$product->id) : route('add.product') }}" method="POST" class="space-y-6 flex flex-col h-full">
        @csrf
 @if(isset($product))
        @method('PUT')
    @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1 overflow-y-auto pb-32">
            <!-- Main form column -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold mb-4">Product Details</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name</label>
                        <input type="text" value="{{isset($product) ?   $product->product_name : ""}}" name="product_name"  placeholder="e.g. Wireless Headphones"
                            class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300" />
                        @error('product_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                       <input type="text" name="category"  placeholder="e.g. Electronics , Furniture"
                       value="{{isset($product) ?$product->category->category_name : ""}}"
                            class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300" />
                        @error('category') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" rows="6" placeholder="Enter a detailed description..." class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300">{{ old('description', isset($product) ? $product->description : "") }}</textarea>
                        @error('description') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

            </div>

            <!-- Right column -->
            <div class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold mb-4">Pricing & Stock</h3>

                    <div class="space-y-4">


                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Price</label>
                                <input type="number" value="{{isset($product) ?   $product->price : ""}}" placeholder="20" min="0" name="price"
                                    class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300" />
                                @error('price') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Stock</label>
                                <input type="number" name="stock_quantity" placeholder="10" min="0"
                                value="{{isset($product) ?   $product->stock_quantity : ""}}"
                                    class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300" />
                                @error('stock_quantity') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

       
        <div class="fixed z-50 flex items-center space-x-3 left-4 right-4 bottom-4 sm:right-6 sm:left-auto sm:bottom-6">
            <div class="flex-1 sm:flex-none"></div>
            <div class="bg-white rounded-xl shadow-lg p-3 w-full sm:w-auto">
                <div class="flex justify-end items-center space-x-3">
                    <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 border border-gray-200 rounded-full text-sm text-gray-700">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-full text-sm shadow">{{isset($product)?"Update Product" : "Add Product"}}</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
