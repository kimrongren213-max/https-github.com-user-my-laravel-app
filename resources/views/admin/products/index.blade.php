@extends('admin.layouts.app')

@section('title', 'Product Management')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header --}}
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-8 rounded-2xl shadow-lg border-l-4 border-blue-400">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                <div>
                    <h2 class="text-3xl font-bold mb-2">📦 Product Management</h2>
                    <p class="text-blue-100">Manage inventory, prices, suppliers, and stock levels.</p>
                </div>
                <div class="flex gap-3">
                    {{-- Add Product Button --}}
                    <a href="{{ route('products.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transition transform hover:scale-105 font-bold">
                        <span>➕</span> Add Product
                    </a>

                    {{-- Promotion Button --}}
                    <a href="{{ route('promotions.index') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2 transition transform hover:scale-105 font-bold">
                        <span>🏷️</span> Promotion
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Product Table --}}
    <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 uppercase font-bold text-gray-700 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-4">Product Info</th>
                        <th class="px-6 py-4">Category / Supplier</th>
                        <th class="px-6 py-4">Pricing (Cost / Sale)</th>
                        <th class="px-6 py-4 text-center">Stock Status</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-blue-50 transition duration-200 border-l-4 border-transparent hover:border-blue-500">
                        {{-- Product Info --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-14 w-14 rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 border-2 border-gray-300 flex-shrink-0 overflow-hidden shadow-md">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center text-gray-500 text-xl">📷</div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-gray-900 text-base">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono bg-gray-100 px-2 py-1 rounded mt-1">{{ $product->barcode ?? 'No Barcode' }}</div>
                                </div>
                            </div>
                        </td>

                        {{-- Category & Supplier --}}
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 w-fit shadow-sm">
                                    📂 {{ $product->category->name ?? 'No Category' }}
                                </span>
                                <span class="text-xs text-gray-600 flex items-center gap-1 bg-orange-50 px-2 py-1 rounded w-fit">
                                    🚚 {{ $product->supplier->name ?? 'No Supplier' }}
                                </span>
                            </div>
                        </td>

                        {{-- Pricing --}}
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1">
                                <span class="font-bold text-lg text-green-600">${{ number_format($product->sale_price, 2) }}</span>
                                <span class="text-xs text-gray-600 bg-gray-100 px-2 py-1 rounded inline-block w-fit">Cost: ${{ number_format($product->cost_price, 2) }}</span>
                            </div>
                        </td>

                        {{-- Stock Status --}}
                        <td class="px-6 py-4 text-center">
                            @if($product->qty == 0)
                                <span class="px-4 py-2 rounded-full text-xs font-bold bg-red-100 text-red-700 shadow-md border-2 border-red-200">
                                    🔴 Out of Stock
                                </span>
                            @elseif($product->qty <= 5)
                                <span class="px-4 py-2 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 shadow-md border-2 border-yellow-200">
                                    ⚠️ Low: {{ $product->qty }}
                                </span>
                            @else
                                <span class="px-4 py-2 rounded-full text-xs font-bold bg-green-100 text-green-700 shadow-md border-2 border-green-200">
                                    ✓ In Stock: {{ $product->qty }}
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                {{-- Edit --}}
                                <a href="{{ route('products.edit', $product->id) }}" class="p-2 text-blue-600 hover:bg-blue-100 hover:text-blue-700 rounded-lg transition font-bold hover:shadow-md">✏️ Edit</a>
                                
                                {{-- Delete --}}
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="p-2 text-red-600 hover:bg-red-100 hover:text-red-700 rounded-lg transition font-bold hover:shadow-md">🗑️ Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="text-gray-400 text-lg">
                                <p class="text-4xl mb-3">📭</p>
                                <p class="font-semibold">No products found.</p>
                                <p class="text-sm mt-2">Start by <a href="{{ route('products.create') }}" class="text-blue-600 hover:underline font-bold">creating a new product</a></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($products->hasPages())
        <div class="p-6 border-t-2 border-gray-200 bg-gray-50">
            {{ $products->links() }}
        </div>
        @endif
    </div>
</div>
@endsection