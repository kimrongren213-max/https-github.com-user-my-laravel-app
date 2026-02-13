@extends('admin.layouts.app')

@section('title', 'Edit Employee')
@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        ✏️ Edit Employee
    </h3>

    <form method="POST" action="{{ route('employees.update', $employee->id) }}" class="space-y-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- រូបភាព Profile --}}
        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
            <div class="shrink-0">
                @if($employee->image)
                    <img src="{{ asset('storage/' . $employee->image) }}" class="h-16 w-16 object-cover rounded-full border border-gray-300">
                @else
                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold border border-blue-200">
                        {{ substr($employee->first_name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Change Image</label>
                <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-white file:text-blue-700 hover:file:bg-blue-50 cursor-pointer">
            </div>
        </div>

        {{-- ឈ្មោះ --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $employee->email) }}" readonly class="w-full px-4 py-2 rounded-lg border border-gray-100 bg-gray-100 text-gray-500 cursor-not-allowed">
        </div>

        {{-- តួនាទី និង ទូរស័ព្ទ --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                <input type="text" name="position" value="{{ old('position', $employee->position) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $employee->phone) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        {{-- ប្រាក់ខែ និង ថ្ងៃចូលធ្វើការ --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Salary ($)</label>
                <input type="number" step="0.01" name="salary" value="{{ old('salary', $employee->salary) }}" class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hire Date</label>
                <input type="date" name="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" required class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        {{-- ប៊ូតុង --}}
        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('employees.index') }}" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Update Employee</button>
        </div>
    </form>
</div>
@endsection