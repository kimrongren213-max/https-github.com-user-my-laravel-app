@extends('admin.layouts.app')
@section('title', 'Position List')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">💼 Positions</h2>
        <a href="{{ route('positions.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            + Add Position
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4 font-semibold text-gray-600">Position Name</th>
                    <th class="px-6 py-4 font-semibold text-gray-600">Base Salary ($)</th>
                    <th class="px-6 py-4 text-center font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($positions as $position)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-gray-800 font-medium">{{ $position->name }}</td>
                    <td class="px-6 py-4 text-gray-600">${{ number_format($position->base_salary, 2) }}</td>
                    <td class="px-6 py-4 text-center flex justify-center gap-3">
                        <a href="{{ route('positions.edit', $position->id) }}" class="text-blue-600 hover:text-blue-800">✏️</a>
                        <form action="{{ route('positions.destroy', $position->id) }}" method="POST" onsubmit="return confirm('Delete this position?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">🗑️</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $positions->links() }}</div>
    </div>
</div>
@endsection