@extends('admin.layouts.app')

@section('title', 'Promotions List')
@section('page-title', 'Promotion Management')

@section('content')
<div class="max-w-7xl mx-auto">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            
            <div>
                <h2 class="text-2xl font-bold text-gray-800">🏷️ All Promotions</h2>
                <p class="text-gray-500 text-sm mt-1">Active campaigns: {{ $promotions->count() }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('products.index') }}" 
                   class="flex items-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 font-medium transition-colors">
                    <span>📦</span> 
                    <span>Products</span>
                </a>

                <a href="{{ route('promotions.create') }}" 
                   class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors shadow-lg shadow-blue-500/30">
                    <span>➕</span> 
                    <span>Add Promotion</span>
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($promotions as $promo)
            <div class="relative bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col overflow-hidden group">
                
                {{-- 🟢 ផ្នែករូបភាព (IMAGE SECTION) - កែសម្រួលត្រង់នេះ --}}
                <div class="h-40 w-full bg-gray-100 relative overflow-hidden">
                    @if($promo->image)
                        {{-- បង្ហាញរូបភាពបើមាន --}}
                        <img src="{{ asset('storage/' . $promo->image) }}" 
                             alt="{{ $promo->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        {{-- បង្ហាញពណ៌ Gradient ជំនួស បើគ្មានរូបភាព --}}
                        <div class="w-full h-full bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center">
                            <span class="text-4xl">🎁</span>
                        </div>
                    @endif

                    {{-- Type Badge (ដាក់ពីលើរូបភាព) --}}
                    <div class="absolute top-3 right-3">
                        <span class="px-2 py-1 text-xs font-bold rounded-md bg-white/90 text-gray-800 shadow-sm uppercase tracking-wide">
                            {{ $promo->type }}
                        </span>
                    </div>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    
                    <div class="text-center mb-4 mt-2">
                        <h3 class="text-gray-500 text-xs font-bold mb-1 uppercase tracking-widest">Discount</h3>
                        <div class="text-3xl font-black text-gray-800">
                            @if($promo->type == 'percent')
                                {{ $promo->discount }}%
                            @else
                                ${{ number_format($promo->discount, 2) }}
                            @endif
                        </div>
                        <h4 class="text-md font-semibold text-gray-700 mt-2 line-clamp-1" title="{{ $promo->name }}">
                            {{ $promo->name }}
                        </h4>
                    </div>

                    <div class="border-t border-dashed border-gray-200 py-3 mb-4 space-y-2">
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>📅 Start:</span>
                            <span class="font-medium text-gray-700">{{ $promo->start_date ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span>⏳ End:</span>
                            <span class="font-medium text-gray-700">{{ $promo->end_date ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mt-auto">
                        <a href="{{ route('promotions.edit', $promo->id) }}" 
                           class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-medium transition-colors text-sm">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('promotions.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Delete this promotion?');" class="block w-full">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium transition-colors text-sm">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full flex flex-col items-center justify-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                <span class="text-6xl mb-4">🎟️</span>
                <h3 class="text-xl font-bold text-gray-800">No Promotions Yet</h3>
                <p class="text-gray-500 mb-6">Create a promotion to boost your sales.</p>
                <a href="{{ route('promotions.create') }}" class="text-blue-600 hover:underline font-medium">
                    Create New Promotion
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection