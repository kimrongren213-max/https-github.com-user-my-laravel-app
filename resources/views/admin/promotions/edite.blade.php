@extends('admin.layouts.app')

@section('title', 'Edit Promotion')
@section('page-title', 'Edit Promotion')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow-sm border">
    <h2 class="text-xl font-bold mb-4">Edit Promotion</h2>
    <form action="{{ route('promotions.update', $promotion->id) }}" method="POST">
        @csrf @method('PUT')
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Promotion Name</label>
                <input type="text" name="name" value="{{ $promotion->name }}" required class="w-full border p-2 rounded">
            </div>
            
            <div class="flex gap-4">
                <div class="w-full">
                     <label class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                    <input type="number" step="0.01" name="discount" value="{{ $promotion->discount }}" required class="w-full border p-2 rounded">
                </div>
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" class="border p-2 rounded w-full">
                        <option value="percent" {{ $promotion->type == 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                        <option value="fixed" {{ $promotion->type == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-4">
                <div class="w-full">
                    <label class="text-xs block mb-1">Start Date</label>
                    <input type="date" name="start_date" value="{{ $promotion->start_date }}" class="w-full border p-2 rounded">
                </div>
                <div class="w-full">
                    <label class="text-xs block mb-1">End Date</label>
                    <input type="date" name="end_date" value="{{ $promotion->end_date }}" class="w-full border p-2 rounded">
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex justify-end gap-3">
             <a href="{{ route('promotions.index') }}" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg">Cancel</a>
            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Update Promotion</button>
        </div>
    </form>
</div>
@endsection