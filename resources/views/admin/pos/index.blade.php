@extends('admin.layouts.app')
@section('title', 'POS System')

@section('content')
<div class="flex h-[calc(100vh-100px)] gap-6 bg-gradient-to-br from-gray-50 to-gray-100 p-4" x-data="posSystem()">
    
    {{-- ផ្នែកខាងឆ្វេង៖ បញ្ជីទំនិញ --}}
    <div class="w-2/3 bg-white p-6 rounded-2xl shadow-lg overflow-hidden flex flex-col border-t-4 border-blue-600">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-3">📦 Products Catalog</h2>
            <input type="text" x-model="search" placeholder="🔍 Search product or scan barcode..." 
                   class="w-full px-5 py-3 mb-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition shadow-sm bg-gray-50 font-medium">
        </div>
        
        <div class="flex-1 overflow-y-auto grid grid-cols-3 gap-4 content-start pr-2">
            @foreach($products as $product)
            <div @click="addToCart({{ $product }})" 
                 x-show="matchesSearch('{{ strtolower($product->name) }}', '{{ $product->barcode }}')"
                 class="cursor-pointer border-2 border-gray-200 p-4 rounded-xl hover:shadow-xl hover:border-blue-500 hover:scale-105 transition bg-gradient-to-br from-white to-gray-50 flex flex-col items-center text-center transform duration-300">
                
                <div class="h-24 w-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg mb-3 overflow-hidden border-2 border-gray-300">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-3xl pt-5 block">📦</span>
                    @endif
                </div>
                <h4 class="font-bold text-sm text-gray-900 line-clamp-2 mb-1">{{ $product->name }}</h4>
                <p class="text-xs text-gray-600 bg-blue-100 text-blue-700 px-2 py-1 rounded-full mb-2 font-semibold">Stock: {{ $product->qty }}</p>
                <p class="text-lg font-bold text-gradient bg-gradient-to-r from-green-500 to-emerald-600 bg-clip-text text-transparent">${{ number_format($product->sale_price, 2) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ផ្នែកខាងស្តាំ៖ កន្ត្រកទំនិញ --}}
    <div class="w-1/3 bg-gradient-to-br from-blue-600 to-blue-700 p-6 rounded-2xl shadow-2xl flex flex-col h-full border-4 border-blue-800 text-white">
        <h2 class="text-2xl font-bold mb-5 flex justify-between items-center">
            <span>🛒 Current Order</span>
            <span class="text-sm bg-blue-400 text-white px-3 py-1 rounded-full font-bold shadow-lg" x-text="cart.length + ' Items'"></span>
        </h2>

        {{-- List Items --}}
        <div class="flex-1 overflow-y-auto space-y-2 mb-6 pr-3">
            <template x-if="cart.length === 0">
                <div class="text-center text-blue-100 mt-16 text-lg font-semibold">
                    <p class="text-4xl mb-3">🛍️</p>
                    <p>Your cart is empty</p>
                </div>
            </template>
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="flex justify-between items-center bg-blue-500 bg-opacity-40 p-3 rounded-lg border-2 border-blue-300 hover:bg-opacity-60 transition">
                    <div class="flex-1">
                        <p class="font-bold text-sm text-white" x-text="item.name"></p>
                        <p class="text-xs text-blue-100">$<span x-text="item.price"></span> × <span x-text="item.qty"></span></p>
                    </div>
                    <div class="text-right mr-3">
                        <p class="font-bold text-sm text-yellow-300">$<span x-text="(item.price * item.qty).toFixed(2)"></span></p>
                    </div>
                    <button @click="removeFromCart(index)" class="text-red-300 text-xs hover:text-red-100 font-bold hover:bg-red-500 bg-opacity-50 px-2 py-1 rounded transition">✕</button>
                </div>
            </template>
        </div>

        {{-- Calculations --}}
        <div class="bg-white bg-opacity-10 backdrop-blur border-2 border-blue-300 rounded-xl p-4 space-y-3 mb-5">
            <div class="flex justify-between text-white font-semibold">
                <span>Subtotal</span>
                <span class="text-lg">$<span x-text="subtotal().toFixed(2)"></span></span>
            </div>
            <div class="flex justify-between items-center text-white font-semibold">
                <span>Discount ($)</span>
                <input type="number" x-model="discount" class="w-24 border-2 border-blue-300 rounded-lg text-right px-3 py-2 bg-blue-400 text-white placeholder-blue-200 font-bold focus:outline-none focus:ring-2 focus:ring-yellow-300">
            </div>
            <div class="border-t-2 border-blue-300 pt-3 flex justify-between text-2xl font-bold text-yellow-300">
                <span>TOTAL</span>
                <span>$<span x-text="total().toFixed(2)"></span></span>
            </div>
        </div>
            
        <button @click="submitSale()" :disabled="cart.length === 0" 
                class="w-full bg-gradient-to-r from-green-400 to-emerald-500 text-white py-4 rounded-xl font-bold hover:from-green-500 hover:to-emerald-600 transition transform hover:scale-105 text-lg shadow-lg disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none">
            💳 PAY NOW
        </button>
    </div>
</div>

{{-- Script Logic --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
function posSystem() {
    return {
        search: '',
        cart: [],
        discount: 0,
        addToCart(product) {
            let item = this.cart.find(i => i.id === product.id);
            if (item) {
                if(item.qty < product.qty) item.qty++;
                else alert('Out of stock!');
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.sale_price),
                    qty: 1
                });
            }
        },
        removeFromCart(index) { this.cart.splice(index, 1); },
        subtotal() { return this.cart.reduce((sum, i) => sum + (i.price * i.qty), 0); },
        total() { return Math.max(0, this.subtotal() - this.discount); },
        matchesSearch(name, barcode) {
            let q = this.search.toLowerCase();
            return name.includes(q) || (barcode && barcode.includes(q));
        },
        submitSale() {
            if(!confirm('Confirm Sale?')) return;
            axios.post('{{ route("pos.store") }}', {
                cart: this.cart,
                discount: this.discount,
                received_amount: this.total()
            }).then(res => {
                alert('Sale Successful!');
                window.location.reload();
            }).catch(err => alert('Error: ' + err.response.data.message));
        }
    }
}
</script>
@endsection