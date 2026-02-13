@extends('admin.layouts.app')

@section('title', 'Employee List')
@section('page-title', 'Employee Management')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- Header Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">👩‍💼 Employee List</h2>
                <p class="text-gray-500 text-sm mt-1">Manage your team members</p>
            </div>
            
            <a href="{{ route('employees.create') }}" 
               class="flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition-colors shadow-lg shadow-blue-500/30">
                <span>➕</span> 
                <span>Add Employee</span>
            </a>
        </div>
    </div>

    {{-- Message Section --}}
    @if(session('success'))
        <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 flex items-center gap-2">
            <span>✅</span> {{ session('success') }}
        </div>
    @endif

    {{-- Filter Notification (Moved outside table) --}}
    @if(request('employee_id'))
        <div class="mb-6 bg-blue-50 text-blue-700 p-4 rounded-lg border border-blue-200 flex justify-between items-center shadow-sm">
            <span class="flex items-center gap-2">
                🔍 កំពុងមើលវត្តមានរបស់បុគ្គលិក ID: <strong>{{ request('employee_id') }}</strong>
            </span>
            <a href="{{ route('employees.index') }}" class="text-sm font-medium underline hover:text-blue-900">
                បង្ហាញទាំងអស់វិញ (Show All)
            </a>
        </div>
    @endif

    {{-- Table Section --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">Position</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">Salary</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($employees as $employee)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        {{-- Name Column --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0">
                                    @if($employee->image)
                                        <img src="{{ asset('storage/' . $employee->image) }}" 
                                             alt="{{ $employee->first_name }}" 
                                             class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center bg-blue-100 text-blue-600 font-bold">
                                            {{ substr($employee->name ?? $employee->first_name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <span class="text-gray-900 font-medium">
                                    {{ $employee->name ?? ($employee->first_name . ' ' . $employee->last_name) }}
                                </span>
                            </div>
                        </td>

                        {{-- Position Column --}}
                        <td class="px-6 py-4 text-gray-600">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-purple-50 text-purple-700 border border-purple-100">
                                {{ $employee->position->name ?? 'N/A' }}
                            </span>
                        </td>

                        {{-- Contact Column --}}
                        <td class="px-6 py-4 text-gray-600">
                            <div class="text-sm">{{ $employee->email }}</div>
                            <div class="text-xs text-gray-400">{{ $employee->phone }}</div>
                        </td>

                        {{-- Salary Column --}}
                        <td class="px-6 py-4 text-gray-900 font-medium">
                            ${{ number_format($employee->position->base_salary ?? 0, 2) }}
                        </td>

                        {{-- Action Column --}}
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-3">
                                
                                {{-- ✅ ប៊ូតុង Attendance (ថ្មី) --}}
                                <a href="{{ route('attendances.index', ['employee_id' => $employee->id]) }}" 
                                   class="text-green-600 hover:text-green-800 transition p-2 hover:bg-green-50 rounded-lg" 
                                   title="Check Attendance">
                                    📅
                                </a>

                                {{-- Edit Button --}}
                                <a href="{{ route('employees.edit', $employee->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition p-2 hover:bg-blue-50 rounded-lg" 
                                   title="Edit">
                                    ✏️
                                </a>

                                {{-- Delete Button --}}
                                <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-500 hover:text-red-700 transition p-2 hover:bg-red-50 rounded-lg" 
                                            onclick="return confirm('Delete this employee?')">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-400">
                            No employees found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection