@extends('admin.layouts.app')

@section('title', 'Create Promotion')
@section('page-title', 'Add New Promotion')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    
    <h2 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2">
        🎟️ Create Promotion
    </h2>

    {{-- សំខាន់៖ ត្រូវដាក់ enctype="multipart/form-data" ដើម្បី Upload រូបបាន --}}
    <form action="{{ route('promotions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf

    {{-- Promotion Name --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Promotion Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Khmer New Year Sale" required 
               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
    </div>
    
    {{-- Promotion Image --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Promotion Image</label>
        <input type="file" name="image" accept="image/*"
               class="block w-full text-sm text-slate-500
                      file:mr-4 file:py-2 file:px-4
                      file:rounded-full file:border-0
                      file:text-sm file:font-semibold
                      file:bg-blue-50 file:text-blue-700
                      hover:file:bg-blue-100
                      cursor-pointer border border-gray-300 rounded-lg p-1">
    </div>

    {{-- Discount & Type --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Discount Amount <span class="text-red-500">*</span></label>
            {{-- ✅ កែសម្រួល៖ បន្ថែម value="{{ old('discount') }}" --}}
            <input type="number" step="0.01" name="discount" value="{{ old('discount') }}" placeholder="0.00" required 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
            <p class="text-xs text-gray-500 mt-1">Please type a number (e.g. 10 or 2.5)</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
            <select name="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
            </select>
        </div>
    </div>

    {{-- Date Range --}}
    <div class="grid grid-cols-2 gap-4">
        <div>
            {{-- ✅ គួរតែដាក់ required បើចាំបាច់ --}}
            <label class="block text-sm font-medium text-gray-700 mb-1">Start Date <span class="text-red-500">*</span></label>
            <input type="date" name="start_date" value="{{ old('start_date') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">End Date <span class="text-red-500">*</span></label>
            <input type="date" name="end_date" value="{{ old('end_date') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
        </div>
    </div>

    {{-- Submit Button --}}
    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-lg hover:bg-blue-700 transition shadow-lg shadow-blue-500/30 mt-2">
        Save Promotion
    </button>
</form>
</div>
@endsection