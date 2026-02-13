@extends('admin.layouts.app')
@section('title', 'Attendance List')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📅 Attendance List</h2>
        <a href="{{ route('attendances.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 shadow-lg">
            + Record Attendance
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-lg border border-green-200">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Employee</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Date</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Check In</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Check Out</th>
                    <th class="px-6 py-4 text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($attendances as $attendance)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $attendance->employee->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $attendance->date }}</td>
                    <td class="px-6 py-4 text-blue-600">{{ $attendance->check_in ?? '-' }}</td>
                    <td class="px-6 py-4 text-red-600">{{ $attendance->check_out ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium 
                            {{ $attendance->status == 'Present' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $attendance->status == 'Late' ? 'bg-yellow-100 text-yellow-700' : '' }}
                            {{ $attendance->status == 'Permission' ? 'bg-blue-100 text-blue-700' : '' }}
                            {{ $attendance->status == 'Absent' ? 'bg-red-100 text-red-700' : '' }}">
                            {{ $attendance->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                        <a href="{{ route('attendances.edit', $attendance->id) }}" class="text-blue-500 hover:text-blue-700">✏️</a>
                        <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" onsubmit="return confirm('Delete this record?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700">🗑️</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-gray-400">No attendance records found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $attendances->links() }}
        </div>
    </div>
</div>
@endsection