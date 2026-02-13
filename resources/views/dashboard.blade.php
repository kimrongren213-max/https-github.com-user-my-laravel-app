@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Cards here (same HTML from previous template) -->
    </div>

    <!-- Recent Sales Table -->
    {{-- <div class="bg-white rounded-lg shadow p-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-semibold text-gray-800">ការលក់ថ្មីៗ (Recent Sales)</h2>
            <a href="#" class="text-pink-500 text-sm hover:underline">មើលច្រើនទៀត</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <!-- Table content here -->
            </table>
        </div>
    </div> --}}
@endsection
