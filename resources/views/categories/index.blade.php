@extends('layouts.app')

@section('title', 'Categories')

@section('content')

        <div class="bg-white p-6 rounded-xl shadow-lg">

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Categories</h1>
                <a href="{{ route('category.form') }}" class="w-full sm:w-auto">
                    <button
                        class="w-full sm:w-auto flex items-center justify-center bg-amber-600 hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg shadow-md transition duration-150">
                        <i class="ri-add-line mr-1"></i>
                        Add Category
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
            <div class="mb-6">

                <div class="w-full">

                    <form method="GET" action="{{ route('categories') }}" class="flex flex-col sm:flex-row sm:flex-wrap gap-3">
                        <div class="relative w-full sm:flex-1 sm:min-w-[220px]">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search categories..."
                                class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-lg focus:ring-amber-700 focus:border-amber-700"
                                aria-label="Search categories">
                            <i class="ri-search-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>


                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1 bg-amber-600 hover:bg-amber-700 text-white py-2 px-4 rounded-lg shadow-sm">
                                <i class="ri-filter-2-line"></i><span>Apply</span>
                            </button>
                            <a href="{{ route('categories') }}"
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
                            <th class="px-6 py-3">CATEGORY NAME</th>
                            <th class="px-6 py-3">PRODUCT COUNT</th>
                            <th class="px-6 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">


                        @foreach ($categories as $category)
                            <tr>

                                <td class="px-6 py-4 font-medium text-gray-900">{{ $category->category_name }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ $category->products->count() }}</td>
                                <td>
                                    <div class="flex gap-7 text-xl">
                                        <form action="{{route("edit.category.form",$id=$category)}}" method="GET">
                                            <button class="hover:scale-140">
                                                <i class="ri-pencil-line hover:text-blue-300 hover:scale-140"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('delete.category', $id = $category->id) }}" method="POST">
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
                @foreach ($categories as $category)
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $category->category_name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $category->description }}</p>
                            </div>
                            <div class="flex gap-3 ml-2">
                                <form action="{{route('edit.category.form',$id=$category)}}" method="GET">
                                    <button class="text-blue-600 hover:text-blue-800">
                                        <i class="ri-pencil-line text-lg"></i>
                                    </button>
                                </form>
                                <form action="{{ route('delete.category', $id = $category->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800">
                                        <i class="ri-delete-bin-6-line text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="text-sm">
                            <span class="text-gray-500">Products:</span>
                            <span class="text-gray-900 ml-1 font-medium">{{ $category->products->count() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

          @if ($categories->hasPages())
                <div class="mt-6">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>

@endsection
