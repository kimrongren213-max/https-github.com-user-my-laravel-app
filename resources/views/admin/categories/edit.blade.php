@extends('admin.layouts.app')
@section('title', 'Edit Category')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h2 class="text-xl font-bold mb-6">Edit Category</h2>
    
    <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        
        <div class="flex justify-center mb-4">
            @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" class="w-24 h-24 rounded-lg object-cover border">
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category Name</label>
            <input type="text" name="name" value="{{ $category->name }}" required class="w-full border px-4 py-2 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Change Image</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
        </div>

        <div class="flex justify-end gap-3 mt-4">
            <a href="{{ route('categories.index') }}" class="text-gray-500 px-4 py-2">Cancel</a>
            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update</button>
        </div>
    </form>
</div>
@endsection