@extends('admin.layouts.app')
@section('content')
<div class="max-w-7xl mx-auto">
    <h2 class="text-2xl font-bold mb-4">💰 Sales Report</h2>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
            <span class="text-gray-500">Total Revenue</span>
            <div class="text-2xl font-bold text-blue-600">${{ number_format($totalSales, 2) }}</div>
        </div>
        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
            <span class="text-gray-500">Today's Sales</span>
            <div class="text-2xl font-bold text-green-600">${{ number_format($todaySales, 2) }}</div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Invoice</th>
                    <th class="p-4">Date</th>
                    <th class="p-4">Cashier</th>
                    <th class="p-4">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-4 font-mono">{{ $sale->invoice_number }}</td>
                    <td class="p-4">{{ $sale->created_at->format('d M Y, h:i A') }}</td>
                    <td class="p-4">{{ $sale->user->name ?? 'N/A' }}</td>
                    <td class="p-4 font-bold text-blue-600">${{ number_format($sale->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $sales->links() }}</div>
    </div>
</div>
@endsection