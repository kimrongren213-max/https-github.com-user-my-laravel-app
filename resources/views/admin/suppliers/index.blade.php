@extends('admin.layouts.app')
@section('title', 'Suppliers List')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🚚 Suppliers</h2>
        <a href="{{ route('suppliers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 shadow-lg transition">
            + Add Supplier
        </a>
    </div>

    {{-- Alert Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 uppercase font-semibold text-gray-700 border-b">
                <tr>
                    <th class="px-6 py-4">Company Name</th>
                    <th class="px-6 py-4">Contact Person</th>
                    <th class="px-6 py-4">Phone / Email</th>
                    <th class="px-6 py-4">Address</th>
                    <th class="px-6 py-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $supplier->name }}</td>
                    <td class="px-6 py-4">{{ $supplier->contact_person ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span>📞 {{ $supplier->phone ?? 'N/A' }}</span>
                            <span class="text-xs text-blue-500">✉️ {{ $supplier->email ?? '' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 truncate max-w-xs">{{ $supplier->address ?? '-' }}</td>
                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="text-blue-600 hover:bg-blue-50 p-2 rounded">✏️</a>
                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Delete this supplier?');">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:bg-red-50 p-2 rounded">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-6 text-gray-400">No suppliers found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $suppliers->links() }}
        </div>
    </div>
</div>
@endsection