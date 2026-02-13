@extends('admin.layouts.app')
@section('title', 'Create Product')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">Add New Product</h2>
    
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            
            {{-- Name --}}
            <div class="col-span-2">
                <label class="block mb-1 font-bold">Product Name</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>

            {{-- Barcode --}}
            <div>
                <label class="block mb-1 font-bold">Barcode</label>
                <input type="text" name="barcode" class="w-full border p-2 rounded" required>
            </div>

            {{-- Qty --}}
            <div>
                <label class="block mb-1 font-bold">Quantity</label>
                <input type="number" name="qty" class="w-full border p-2 rounded" required>
            </div>

            {{-- Category --}}
            <div>
                <label class="block mb-1 font-bold">Category</label>
                <select name="category_id" class="w-full border p-2 rounded" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Supplier --}}
            <div>
                <label class="block mb-1 font-bold">Supplier</label>
                <select name="supplier_id" class="w-full border p-2 rounded" required>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Cost Price --}}
            <div>
                <label class="block mb-1 font-bold">Cost Price ($)</label>
                <input type="number" step="0.01" name="cost_price" class="w-full border p-2 rounded" required>
            </div>

            {{-- Sale Price --}}
            <div>
                <label class="block mb-1 font-bold">Sale Price ($)</label>
                <input type="number" step="0.01" name="sale_price" class="w-full border p-2 rounded" required>
            </div>

            {{-- Image --}}
            <div class="col-span-2">
                <label class="block mb-1 font-bold">Product Image</label>
                <input type="file" name="image" class="w-full border p-2 rounded">
            </div>
        </div>

        <button type="submit" class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Product</button>
    </form>
</div>
@endsection