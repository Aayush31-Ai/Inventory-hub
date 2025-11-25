@extends('layouts.app')

@section('title', 'Products')

@section('content')

        <div class="bg-white p-6 rounded-xl shadow-lg">

            <div class="flex flex-col sm:flex-row my-4 justify-between items-start sm:items-center gap-4 mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Products</h1>
                <a href="{{ route('product.form') }}" class="w-full sm:w-auto">
                    <button
                        class="w-full sm:w-auto flex items-center justify-center bg-amber-600 hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-150">
                        <i class="ri-add-line mr-1"></i>
                        Add Product
                    </button>
                </a>

            </div>
            @if (session('success'))
                <div id="success-alert" role="alert"
                    class="mb-4 p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 flex justify-between items-start">
                    <div>
                        <div class="font-semibold">Success</div>
                        <div class="text-sm mt-1">{{ session('success') }}</div>
                    </div>
                    <button type="button" aria-label="Dismiss" onclick="document.getElementById('success-alert')?.remove()"
                        class="ml-4 text-emerald-600 hover:text-emerald-800">&times;</button>
                </div>
            @endif
            <div class="md:my-12 mb-6">

                <div class="w-full">

                    <form method="GET" action="{{ route('products') }}" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <div class="relative w-full sm:flex-1 sm:min-w-[220px]">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search products..."
                                class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:ring-amber-700 focus:border-amber-700"
                                aria-label="Search products">
                            <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>

                        <div class="relative w-full sm:w-auto">
                            <select name="category" aria-label="Filter by category"
                                class="w-full appearance-none py-2 pl-10 pr-8 border border-gray-300 rounded-lg focus:ring-amber-700 focus:border-amber-700">
                                <option value="" {{ request('category') ? '' : 'selected' }}>All Categories</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->category->id }}"
                                        {{ request('category') == $product->category->id ? 'selected' : '' }}>
                                        {{ $product->category->category_name }}</option>
                                @endforeach
                            </select>
                            <i class="ri-price-tag-3-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>

                        <div class="relative w-full sm:w-auto">
                            <select name="sort_by" aria-label="Sort products"
                                class="w-full appearance-none py-2 pl-10 pr-8 border border-gray-300 rounded-lg focus:ring-amber-700 focus:border-amber-700">
                                <option value="" {{ request('sort_by') ? '' : 'selected' }}>Sort by</option>
                                <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Price (Low to
                                    High)</option>
                                <option value="stock" {{ request('sort_by') == 'stock' ? 'selected' : '' }}>Stock (High to
                                    Low)</option>
                            </select>
                            <i class="ri-sort-desc absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                                </path>
                            </svg>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1 bg-amber-600 hover:bg-amber-700 text-white py-2 px-4 rounded-lg shadow-sm">
                                <i class="ri-filter-2-line"></i><span>Apply</span>
                            </button>
                            <a href="{{ route('products') }}"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 px-4 rounded-lg"
                                aria-label="Reset filters">
                                <i class="ri-refresh-line"></i><span>Reset</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 bg-gray-50">
                            <th class="px-6 py-3">PRODUCT NAME</th>
                            <th class="px-6 py-3">DESCRIPTION</th>
                            <th class="px-6 py-3">CATEGORY</th>
                            <th class="px-6 py-3">PRICE</th>
                            <th class="px-6 py-3">STOCK</th>
                            <th class="px-6 py-3">STATUS</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">


                        @foreach ($products as $product)
                            <tr>

                                <td class="px-6 py-4 font-medium text-gray-900">{{ $product->product_name }}</td>
                                <td class="px-4 py-4  text-gray-600">{{$product->description  }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $product->category->category_name }}</td>
                                <td class="px-6 py-4 text-gray-600">${{ $product->price }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $product->stock_quantity }}</td>
                                <td class="px-6 py-4">
                                    @if ($product->stock_quantity < 10)
                                        <span
                                            class="px-4 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Low
                                            Stock</span>
                                    @elseif($product->stock_quantity >= 50)
                                        <span
                                            class="px-4 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">High
                                            Stock</span>
                                    @else
                                        <span
                                            class="px-4 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Medium
                                            Stock</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-7 text-xl">
                                        <form action="{{route("edit.product.form",$id=$product)}}" method="GET">
                                            <button class="hover:scale-140">
                                                <i class="ri-pencil-line hover:text-blue-300 hover:scale-140"></i>
                                            </button>

                                        </form>

                                        <form action="{{ route('delete.product', $id = $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="hover:scale-140">
                                                <i class="ri-delete-bin-6-line hover:text-red-500 "></i>
                                            </button>
                                        </form>

                                    </div>

                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="md:hidden space-y-4">
                @foreach ($products as $product)
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $product->product_name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $product->description }}</p>
                            </div>
                            <div class="flex gap-3 ml-2">
                                <form action="{{route('edit.product.form',$id=$product)}}" method="GET">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="ri-pencil-line text-lg"></i>
                                    </button>
                                </form>
                                <form action="{{ route('delete.product', $id = $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="ri-delete-bin-6-line text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div>
                                <span class="text-gray-500">Category:</span>
                                <span class="text-gray-900 ml-1">{{ $product->category->category_name }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Price:</span>
                                <span class="text-gray-900 ml-1">${{ $product->price }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500">Stock:</span>
                                <span class="text-gray-900 ml-1">{{ $product->stock_quantity }}</span>
                            </div>
                            <div>
                                @if ($product->stock_quantity < 10)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Low Stock</span>
                                @elseif($product->stock_quantity >= 50)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">High Stock</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Medium Stock</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

@endsection
