@extends('admin.layouts.app')
@section('title', 'Transaction Report')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">🔄 Stock Transactions</h2>
        
        {{-- Form Filter --}}
        <form method="GET" action="{{ route('reports.transactions') }}" class="flex gap-2">
            <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 outline-none text-sm" onchange="this.form.submit()">
                <option value="all">All Types</option>
                <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>📥 Stock In</option>
                <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>📤 Stock Out</option>
                <option value="broken" {{ request('type') == 'broken' ? 'selected' : '' }}>💔 Broken</option>
                <option value="sale" {{ request('type') == 'sale' ? 'selected' : '' }}>💰 Sale</option>
                <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>🚚 Transfer</option>
            </select>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left whitespace-nowrap">
                <thead class="bg-gray-50 border-b border-gray-100 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="p-4 font-semibold">Date</th>
                        <th class="p-4 font-semibold">Product</th>
                        <th class="p-4 font-semibold">Type</th>
                        <th class="p-4 font-semibold">Qty</th>
                        <th class="p-4 font-semibold">User</th>
                        <th class="p-4 font-semibold">Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $trx)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-4 text-gray-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-4 font-medium text-gray-800">
                            {{ $trx->product->name ?? 'Deleted Product' }}
                        </td>
                        <td class="p-4">
                            @php
                                $colors = [
                                    'in' => 'bg-green-100 text-green-700 border-green-200',
                                    'out' => 'bg-orange-100 text-orange-700 border-orange-200',
                                    'broken' => 'bg-red-100 text-red-700 border-red-200',
                                    'sale' => 'bg-blue-100 text-blue-700 border-blue-200',
                                    'transfer' => 'bg-purple-100 text-purple-700 border-purple-200',
                                ];
                                $labels = [
                                    'in' => '📥 In', 'out' => '📤 Out', 'broken' => '💔 Broken',
                                    'sale' => '💰 Sale', 'transfer' => '🚚 Transfer'
                                ];
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase border {{ $colors[$trx->type] ?? 'bg-gray-100 text-gray-600' }}">
                                {{ $labels[$trx->type] ?? $trx->type }}
                            </span>
                        </td>
                        <td class="p-4 font-bold text-gray-800">
                            {{ $trx->type == 'in' ? '+' : '-' }}{{ $trx->qty }}
                        </td>
                        <td class="p-4 text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-gray-200 flex items-center justify-center text-xs">
                                    {{ substr($trx->user->name ?? 'S', 0, 1) }}
                                </div>
                                {{ $trx->user->name ?? 'System' }}
                            </div>
                        </td>
                        <td class="p-4 text-sm text-gray-400 italic">{{ $trx->note ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-gray-400 flex flex-col items-center justify-center">
                            <span class="text-3xl mb-2">📄</span>
                            No transactions found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Pagination --}}
        @if($transactions->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection