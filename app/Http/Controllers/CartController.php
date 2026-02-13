<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
{
    // 1. មើលកន្ត្រកទំនិញ
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('client.cart', compact('cart', 'total'));
    }

    // 2. ដាក់ចូលកន្ត្រក
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->sale_price ?? $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'បានដាក់ចូលកន្ត្រកជោគជ័យ!');
    }

    // 3. កែប្រែចំនួន (Update Quantity)
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            session()->flash('success', 'កន្ត្រកត្រូវបានកែប្រែ!');
        }
    }

    // 4. លុបចេញពីកន្ត្រក (Remove)
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'ទំនិញត្រូវបានលុបចេញ!');
        }
    }

    // 5. បង្ហាញផ្ទាំង Checkout
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if(count($cart) == 0) {
            return redirect()->route('user.products')->with('error', 'កន្ត្រកទំនិញទទេ!');
        }

        $total = 0;
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('client.checkout', compact('cart', 'total'));
    }

    // 6. ដំណើរការកុម្ម៉ង់ទិញ (Place Order)
public function placeOrder(Request $request)
{
    // ១. កែ Validation ឱ្យសាមញ្ញបំផុត (ឈប់បង្ខំឱ្យដាក់រូបភាព)
    $request->validate([
        'phone' => 'required',
        'address' => 'required',
    ]);

    $cart = session()->get('cart');
    if (!$cart) { return redirect()->route('home'); }

    $total = 0;
    foreach($cart as $item) { $total += $item['price'] * $item['quantity']; }

    try {
        DB::beginTransaction();

        // ២. បង្កើត Order (ទុក payment_receipt ឱ្យនៅទំនេរ ឬ null)
        $order = Order::create([
            'user_id' => Auth::id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'total_amount' => $total,
            'payment_method' => 'manual', // កំណត់យក ACLEDA ជាគោល
            'payment_status' => 'pending',
            'status' => 'pending'
        ]);

        foreach($cart as $id => $details) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'product_name' => $details['name'],
                'quantity' => $details['quantity'],
                'price' => $details['price'],
            ]);
        }

        DB::commit();

        // ៣. ផ្ញើដំណឹងទៅ Telegram
        $this->sendTelegramNotification($order);

        // ៤. សម្អាតកន្ត្រក និងរុញទៅ Home page ភ្លាមៗ
        session()->forget('cart');
        return redirect()->route('home')->with('success', 'អរគុណសម្រាប់ការបញ្ជាទិញ!');

    } catch (\Exception $e) {
        DB::rollback();
        return redirect()->back()->with('error', 'បញ្ហា៖ ' . $e->getMessage());
    }
}

    // 🤖 Private Method សម្រាប់ Telegram Bot
    private function sendTelegramNotification($order)
    {
        $token = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        if (!$token || !$chatId) return;

        $caption = "🔔 *មានការកុម្ម៉ង់ថ្មី! (Order #" . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ")* \n\n"
                 . "👤 អតិថិជន: " . (Auth::user()->name ?? 'ភ្ញៀវ') . "\n"
                 . "💰 សរុប: $" . number_format($order->total_amount, 2) . "\n"
                 . "💳 បង់តាម: " . strtoupper($order->payment_method) . "\n"
                 . "📞 ទូរស័ព្ទ: " . $order->phone . "\n"
                 . "📍 អាសយដ្ឋាន: " . $order->address . "\n\n"
                 . "🔗 [ពិនិត្យក្នុង Dashboard](" . url('/admin/orders') . ")";

        if ($order->payment_receipt && Storage::disk('public')->exists($order->payment_receipt)) {
            $photoPath = storage_path('app/public/' . $order->payment_receipt);
            Http::attach('photo', file_get_contents($photoPath), basename($photoPath))
                ->post("https://api.telegram.org/bot{$token}/sendPhoto", [
                    'chat_id' => $chatId,
                    'caption' => $caption,
                    'parse_mode' => 'Markdown'
                ]);
        } else {
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $caption,
                'parse_mode' => 'Markdown'
            ]);
        }
    }
}