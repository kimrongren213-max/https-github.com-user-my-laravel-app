@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')
@section('page-title', 'Dashboard Overview')

@section('content')
<div class="max-w-7xl mx-auto">
    {{-- ផ្នែកទី ១: Cards បង្ហាញទិន្នន័យសរុប (រក្សាទុកដដែល) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Revenue Card --}}
        <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl shadow-md border-2 border-green-300 hover:shadow-lg transition transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-700 text-sm font-bold uppercase tracking-wide">Total Revenue</p>
                    <h3 class="text-3xl font-bold text-green-900 mt-2">${{ number_format($totalRevenue ?? 0, 2) }}</h3>
                </div>
                <div class="p-4 rounded-lg bg-green-200 text-green-700 text-3xl">💰</div>
            </div>
        </div>
        {{-- ... (Card ផ្សេងៗទៀតរក្សាទុកដូចដើម) --}}
    </div>

    {{-- ផ្នែកទី ២: ផ្លូវកាត់រហ័ស (រក្សាទុកដដែល) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Quick Action Links --}}
    </div>

    {{-- ផ្នែកទី ៣: តារាងបញ្ជាទិញចុងក្រោយ (កែសម្រួលថ្មីសម្រាប់ Payment Verification) --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-gray-50 to-white">
            <div>
                <h3 class="font-bold text-gray-900 text-lg">📋 Recent Orders & Payments</h3>
                <p class="text-gray-500 text-xs mt-1">Verify customer receipts and manage orders</p>
            </div>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow-sm">
                View All Orders →
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-100 uppercase font-bold text-gray-700 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">👤 Customer</th>
                        <th class="px-6 py-4 text-center">🧾 Receipt</th>
                        <th class="px-6 py-4">💵 Total</th>
                        <th class="px-6 py-4 text-center">💳 Payment</th>
                        <th class="px-6 py-4 text-center">⚙️ Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($recentOrders ?? [] as $order)
                    <tr class="hover:bg-blue-50 transition duration-200 border-l-4 {{ $order->payment_status == 'paid' ? 'border-green-500' : 'border-yellow-500' }}">
                        <td class="px-6 py-4 font-bold text-gray-900">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $order->user->name ?? 'Guest' }}</div>
                            <div class="text-xs text-gray-500">{{ $order->created_at->format('d M, Y H:i') }}</div>
                        </td>
                        
                        {{-- រូបភាពវិក្កយបត្រ (Payment Receipt) --}}
                        <td class="px-6 py-4 text-center">
                            @if($order->payment_receipt)
                                <a href="{{ asset('storage/' . $order->payment_receipt) }}" target="_blank" class="inline-block">
                                    <img src="{{ asset('storage/' . $order->payment_receipt) }}" 
                                         class="w-10 h-10 object-cover rounded shadow-sm border border-gray-200 hover:scale-125 transition">
                                </a>
                            @else
                                <span class="text-gray-400 text-xs italic">No Image</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-bold text-green-600">${{ number_format($order->total_amount, 2) }}</td>
                        
                        {{-- ស្ថានភាពបង់ប្រាក់ (Payment Status) --}}
                        <td class="px-6 py-4 text-center">
                            @if($order->payment_status == 'paid')
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-green-100 text-green-700 border border-green-200 uppercase">
                                    ✓ Paid
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-yellow-100 text-yellow-700 border border-yellow-200 uppercase">
                                    ⏳ Pending
                                </span>
                            @endif
                        </td>

                        {{-- ប៊ូតុង Confirm Payment --}}
                        <td class="px-6 py-4 text-center">
                            @if($order->payment_status == 'pending' && $order->payment_method == 'manual')
                                <form action="{{ route('admin.orders.confirmPayment', $order->id) }}" method="POST" onsubmit="return confirm('តើអ្នកបានពិនិត្យវិក្កយបត្រត្រឹមត្រូវហើយឬនៅ?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700 font-bold transition shadow-sm">
                                        Confirm
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">Verified</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">No orders to verify.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection