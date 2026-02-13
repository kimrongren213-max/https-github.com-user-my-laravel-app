@extends('admin.layouts.app')
@section('title', 'Add Employee')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100">
    <h3 class="text-2xl font-bold text-gray-800 mb-6">👤 Add Employee</h3>

    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Image --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Profile Image</label>
            <input type="file" name="image" class="block w-full text-sm border border-gray-300 rounded-lg p-1">
        </div>

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" required class="w-full px-4 py-2 rounded-lg border border-gray-300">
        </div>

        {{-- Email & Phone --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required class="w-full px-4 py-2 rounded-lg border border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" class="w-full px-4 py-2 rounded-lg border border-gray-300">
            </div>
        </div>

        {{-- Position (Dropdown) & Start Date --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position <span class="text-red-500">*</span></label>
                <select name="position_id" required class="w-full px-4 py-2 rounded-lg border border-gray-300 bg-white">
                    <option value="">-- Select Position --</option>
                    @foreach($positions as $position)
                        <option value="{{ $position->id }}">{{ $position->name }} (${{ $position->base_salary }})</option>
                    @endforeach
                </select>
                @if($positions->isEmpty())
                    <p class="text-xs text-red-500 mt-1">Please add positions first!</p>
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                <input type="date" name="start_date" required class="w-full px-4 py-2 rounded-lg border border-gray-300">
            </div>
        </div>

        <div class="pt-4 flex justify-end gap-3">
            <a href="{{ route('employees.index') }}" class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg">Cancel</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Save Employee</button>
        </div>
    </form>
</div>
@endsection