@extends('admin.layouts.app')
@section('title', 'Add Position')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h2 class="text-xl font-bold mb-6 text-gray-800">Add New Position</h2>

    <form action="{{ route('positions.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Position Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" required placeholder="e.g. Manager" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Base Salary ($) <span class="text-red-500">*</span></label>
            <input type="number" step="0.01" name="base_salary" required placeholder="0.00" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('positions.index') }}" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Save</button>
        </div>
    </form>
</div>
@endsection