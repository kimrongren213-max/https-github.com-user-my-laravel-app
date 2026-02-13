@extends('admin.layouts.app')

@section('title', 'Settings')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header Section --}}
    <div class="mb-8">
        <div class="bg-gradient-to-r from-gray-800 to-gray-900 text-white p-8 rounded-2xl shadow-lg border-l-4 border-gray-600">
            <h2 class="text-3xl font-bold mb-2">⚙️ Settings & Configuration</h2>
            <p class="text-gray-300">Manage categories, positions, and suppliers</p>
        </div>
    </div>

    {{-- ✅ Message Alert --}}
    @if(session('success'))
    <div class="mb-6 p-4 rounded-lg bg-green-50 border-2 border-green-300 text-green-700 flex items-center justify-between shadow-md animate-fade-in-down">
        <div class="flex items-center gap-3">
            <span class="text-2xl">✅</span>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 font-bold text-xl">&times;</button>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-6 p-4 rounded-lg bg-red-50 border-2 border-red-300 text-red-700 flex items-center justify-between shadow-md">
        <div>
            <div class="font-bold mb-2">❌ Errors Found:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 font-bold text-xl ml-4">&times;</button>
    </div>
    @endif

    {{-- Settings Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- 1. CATEGORIES CARD --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-100 to-blue-50 px-6 py-4 border-b-2 border-blue-200">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-900 flex items-center gap-2">📂 Categories</h3>
                    <span class="text-sm bg-blue-200 text-blue-700 font-bold px-3 py-1 rounded-full">
                        {{ isset($categories) ? $categories->count() : 0 }}
                    </span>
                </div>
            </div>

            <div class="p-4">
                {{-- Create Form --}}
                <form action="{{ route('categories.store') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="New Category..." required 
                           class="flex-1 px-4 py-2 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 text-sm font-medium">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-bold shadow-md">➕</button>
                </form>

                {{-- List --}}
                <div class="max-h-64 overflow-y-auto space-y-2">
                    @if(isset($categories))
                        @forelse($categories as $category)
                        <div class="flex justify-between items-center bg-gradient-to-r from-blue-50 to-white px-4 py-3 rounded-lg border-2 border-blue-100 group hover:border-blue-300 hover:shadow-md transition">
                            <span class="text-gray-800 font-medium">{{ $category->name }}</span>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Delete category?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 hover:bg-red-50 px-2 py-1 rounded transition font-bold text-lg">🗑️</button>
                            </form>
                        </div>
                        @empty
                        <p class="text-center text-gray-400 text-sm py-6">📭 No categories found.</p>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>

        {{-- 2. POSITIONS CARD --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-purple-100 to-purple-50 px-6 py-4 border-b-2 border-purple-200">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-lg text-gray-900 flex items-center gap-2">💼 Positions</h3>
                    <span class="text-sm bg-purple-200 text-purple-700 font-bold px-3 py-1 rounded-full">
                        {{ isset($positions) ? $positions->count() : 0 }}
                    </span>
                </div>
            </div>

            <div class="p-4">
                {{-- Create Form --}}
                <form action="{{ route('positions.store') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="New Position..." required 
                           class="flex-1 px-4 py-2 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 text-sm font-medium">
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition font-bold shadow-md">➕</button>
                </form>

                {{-- List --}}
                <div class="max-h-64 overflow-y-auto space-y-2">
                    @if(isset($positions))
                        @forelse($positions as $position)
                        <div class="flex justify-between items-center bg-gradient-to-r from-purple-50 to-white px-4 py-3 rounded-lg border-2 border-purple-100 group hover:border-purple-300 hover:shadow-md transition">
                            <span class="text-gray-800 font-medium">{{ $position->name }}</span>
                            <form action="{{ route('positions.destroy', $position->id) }}" method="POST" onsubmit="return confirm('Delete position?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 hover:bg-red-50 px-2 py-1 rounded transition font-bold text-lg">🗑️</button>
                            </form>
                        </div>
                        @empty
                        <p class="text-center text-gray-400 text-sm py-6">📭 No positions found.</p>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>

        {{-- 3. SUPPLIERS CARD --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden flex flex-col">
            <div class="bg-gradient-to-r from-orange-100 to-orange-50 px-6 py-4 border-b-2 border-orange-200">
                <h3 class="font-bold text-lg text-gray-900 flex items-center gap-2">🚚 Suppliers</h3>
            </div>

            <div class="p-6 flex-1 flex flex-col justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">Manage external partners and supply chains for your business.</p>
                    
                    <div class="flex items-center gap-4 mb-6 bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-xl border-2 border-orange-200">
                        <div class="p-4 bg-orange-600 text-white rounded-full text-2xl shadow-md">📦</div>
                        <div>
                            <p class="text-sm text-gray-600 font-medium">Total Suppliers</p>
                            <p class="text-3xl font-bold text-orange-700">{{ $totalSuppliers ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('suppliers.index') }}" class="block w-full text-center bg-gradient-to-r from-orange-600 to-orange-700 text-white py-3 rounded-lg hover:from-orange-700 hover:to-orange-800 transition font-bold shadow-lg mt-4">
                    Manage Suppliers →
                </a>
            </div>
        </div>

    </div>
</div>
@endsection