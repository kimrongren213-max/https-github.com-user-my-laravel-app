@extends('admin.layouts.app')

@section('title', 'Members Report')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Header --}}
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white p-8 rounded-2xl shadow-lg border-l-4 border-blue-400 flex justify-between items-center">
            <div>
                <h2 class="text-3xl font-bold mb-2">👥 Members Report</h2>
                <p class="text-blue-100">Customer analytics and detailed insights</p>
            </div>
            <a href="{{ route('reports.index') }}" class="bg-white text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-bold transition">⬅️ Back</a>
        </div>
    </div>

    {{-- ស្ថិតិសង្ខេប --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl border-2 border-blue-300 shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-700 font-bold uppercase">Total Members</p>
                    <h3 class="text-4xl font-bold text-blue-900 mt-2">{{ $totalMembers }}</h3>
                </div>
                <div class="text-5xl">👥</div>
            </div>
        </div>
        <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl border-2 border-green-300 shadow-md">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-green-700 font-bold uppercase">New This Month</p>
                    <h3 class="text-4xl font-bold text-green-900 mt-2">+{{ $newMembersThisMonth }}</h3>
                </div>
                <div class="text-5xl">🆕</div>
            </div>
        </div>
    </div>

    {{-- តារាងសមាជិក --}}
    <div class="bg-white rounded-2xl shadow-lg border-2 border-gray-100 overflow-hidden">
        <div class="p-6 border-b-2 border-gray-200 bg-gradient-to-r from-gray-100 to-gray-50 font-bold text-gray-900 text-lg">
            📋 Latest Members List
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 uppercase font-bold text-gray-700 border-b-2 border-gray-300">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Joined Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($members as $member)
                    <tr class="hover:bg-blue-50 transition duration-200 border-l-4 border-transparent hover:border-blue-500">
                        <td class="px-6 py-4 font-semibold text-gray-600">{{ str_pad($member->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4 font-bold text-gray-900">{{ $member->name }}</td>
                        <td class="px-6 py-4 text-gray-700">📧 {{ $member->email }}</td>
                        <td class="px-6 py-4">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                📱 {{ $member->phone ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $member->created_at->format('d M, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="text-gray-400 text-lg">
                                <p class="text-4xl mb-2">👥</p>
                                <p class="font-semibold">No members found.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($members->hasPages())
        <div class="p-6 border-t-2 border-gray-200 bg-gray-50">
            {{ $members->links() }}
        </div>
        @endif
    </div>
</div>
@endsection