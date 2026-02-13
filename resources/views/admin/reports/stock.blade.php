@extends('admin.layouts.app')

@section('title', 'Stock Report')
@section('page-title', 'Stock Inventory Report')

@section('content')

{{-- បន្ថែម CSS សម្រាប់ Print --}}
<style>
    @media print {
        /* លាក់ Sidebar, Header និងផ្នែកផ្សេងៗដែលមិនចាំបាច់ */
        nav, aside, header, footer, .no-print {
            display: none !important;
        }

        /* កែសម្រួលឱ្យផ្នែក Content ពេញទំព័រពេល Print */
        body, .main-content, .content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background: white !important;
        }

        /* លាក់ប៊ូតុង Print ខ្លួនឯង */
        .print-btn {
            display: none !important;
        }

        /* ធ្វើឱ្យតារាងមើលទៅច្បាស់ល្អ */
        .table-container {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }
    }
</style>

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8 print:border-none print:shadow-none">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    📦 Stock Inventory
                </h2>
                <p class="text-gray-500 text-sm mt-1">Overview of all product stock levels.</p>
            </div>
            
            {{-- បន្ថែម class "print-btn" ដើម្បីលាក់ពេល print --}}
            <button onclick="window.print()" class="print-btn flex items-center gap-2 px-5 py-2.5 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition shadow-lg shadow-gray-500/30">
                <span>🖨️</span> Print Report
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-container bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase">Product Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase">Category</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-500 uppercase">Current Stock</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="h-10 w-10 rounded-lg object-cover border border-gray-200">
                                @else
                                    <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-xs">No Img</div>
                                @endif
                                <span class="font-medium text-gray-900">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $product->category->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-gray-900 font-medium">
                            ${{ number_format($product->sale_price, 2) }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-bold text-lg {{ $product->qty <= 5 ? 'text-red-600' : 'text-gray-800' }}">
                                {{ $product->qty }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($product->qty == 0)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">Out of Stock</span>
                            @elseif($product->qty <= 5)
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Low Stock</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">In Stock</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">No products found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (លាក់ពេល Print ដែរ) --}}
        <div class="p-4 border-t border-gray-100 print-btn">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection