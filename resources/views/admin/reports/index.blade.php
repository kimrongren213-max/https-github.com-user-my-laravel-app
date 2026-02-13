@extends('admin.layouts.app')
@section('title', 'Reports Center')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-8">
        <div class="bg-gradient-to-r from-orange-600 to-red-600 text-white p-8 rounded-2xl shadow-lg border-l-4 border-orange-400">
            <div>
                <h2 class="text-3xl font-bold mb-2">📊 Reports Center</h2>
                <p class="text-orange-100">Analyze your business data with comprehensive reports and insights</p>
            </div>
        </div>
    </div>

    {{-- Reports Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Sales Report --}}
        <a href="{{ route('reports.sales') }}" class="group h-full">
            <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl shadow-lg border-2 border-green-300 hover:border-green-500 transition transform hover:scale-105 hover:shadow-xl h-full">
                <div class="text-4xl mb-3 group-hover:scale-125 transition-transform">💰</div>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Sales Report</h3>
                <p class="text-sm text-gray-700">Daily sales, revenue analytics</p>
                <div class="mt-4 text-xs text-green-700 font-bold bg-green-200 px-3 py-1 rounded-full w-fit">View Report →</div>
            </div>
        </a>

        {{-- Stock Report --}}
        <a href="{{ route('reports.stock') }}" class="group h-full">
            <div class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl shadow-lg border-2 border-purple-300 hover:border-purple-500 transition transform hover:scale-105 hover:shadow-xl h-full">
                <div class="text-4xl mb-3 group-hover:scale-125 transition-transform">📦</div>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Stock Report</h3>
                <p class="text-sm text-gray-700">Inventory levels, low stock alerts</p>
                <div class="mt-4 text-xs text-purple-700 font-bold bg-purple-200 px-3 py-1 rounded-full w-fit">View Report →</div>
            </div>
        </a>

        {{-- Transactions --}}
        <a href="{{ route('reports.transactions') }}" class="group h-full">
            <div class="p-6 bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl shadow-lg border-2 border-orange-300 hover:border-orange-500 transition transform hover:scale-105 hover:shadow-xl h-full">
                <div class="text-4xl mb-3 group-hover:scale-125 transition-transform">🔄</div>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Transactions</h3>
                <p class="text-sm text-gray-700">Stock In, Out, Broken, Transfers</p>
                <div class="mt-4 text-xs text-orange-700 font-bold bg-orange-200 px-3 py-1 rounded-full w-fit">View Report →</div>
            </div>
        </a>

        {{-- Members Report --}}
        <a href="{{ route('reports.members') }}" class="group h-full">
            <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl shadow-lg border-2 border-blue-300 hover:border-blue-500 transition transform hover:scale-105 hover:shadow-xl h-full">
                <div class="text-4xl mb-3 group-hover:scale-125 transition-transform">👥</div>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Members Report</h3>
                <p class="text-sm text-gray-700">Customer analytics and insights</p>
                <div class="mt-4 text-xs text-blue-700 font-bold bg-blue-200 px-3 py-1 rounded-full w-fit">View Report →</div>
            </div>
        </a>
    </div>

    {{-- Additional Info Section --}}
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Quick Stats --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 p-6">
            <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">📈 Quick Stats</h3>
            <ul class="space-y-3 text-sm text-gray-700">
                <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Real-time data updates</li>
                <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Customizable date ranges</li>
                <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Export functionality</li>
            </ul>
        </div>

        {{-- Export Options --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 p-6">
            <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">💾 Export</h3>
            <ul class="space-y-3 text-sm text-gray-700">
                <li class="flex items-center gap-2"><span class="text-green-600 font-bold">•</span> Export to Excel</li>
                <li class="flex items-center gap-2"><span class="text-green-600 font-bold">•</span> Export to PDF</li>
                <li class="flex items-center gap-2"><span class="text-green-600 font-bold">•</span> Schedule reports</li>
            </ul>
        </div>

        {{-- Data Insights --}}
        <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 p-6">
            <h3 class="font-bold text-lg text-gray-900 mb-4 flex items-center gap-2">💡 Features</h3>
            <ul class="space-y-3 text-sm text-gray-700">
                <li class="flex items-center gap-2"><span class="text-orange-600 font-bold">•</span> Visual charts & graphs</li>
                <li class="flex items-center gap-2"><span class="text-orange-600 font-bold">•</span> Trend analysis</li>
                <li class="flex items-center gap-2"><span class="text-orange-600 font-bold">•</span> Detailed breakdowns</li>
            </ul>
        </div>
    </div>
</div>
@endsection