@extends('layouts.app')

@section('title', 'Add New Category')

@section('content')
<div class="max-w-4xl mx-auto p-6 md:p-10">
    <div class="mb-6 text-sm text-gray-600">
        <a href="{{ route('products') }}" class="text-amber-600">Categories</a> / <span class="text-gray-500">Add New Category</span>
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

    <h2 class="text-3xl font-extrabold mb-6">Add New Category</h2>

    <form action="{{isset($category) ? route('edit.category',$id=$category->id) : route('add.category')}}" method="POST" class="space-y-6">
        @csrf
@if (isset($category)
)
 @method('PUT')
@endif
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold mb-4">Category Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category Name</label>
                    <input type="text" value="{{ old('category_name', isset($category) ? $category->category_name : '') }}"
                     placeholder="e.g. Electronics, Furniture"
                        name="category_name"
                        class="w-full border border-gray-200 rounded-md px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-amber-300" required />
                    @error('category_name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

            </div>
        </div>

        <div class="flex justify-end items-center space-x-3 bg-white rounded-xl shadow-sm p-4">
            <a href="{{ url()->previous() }}" class="inline-flex items-center px-4 py-2 border border-gray-200 rounded-md text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="inline-flex items-center px-6 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-md text-sm shadow-sm">
               {{isset($category) ? "Updated Category " : "Add Category" }}
            </button>
        </div>
    </form>
</div>
@endsection
