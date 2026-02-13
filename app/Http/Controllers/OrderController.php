<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // ✅ បន្ថែម Class នេះសម្រាប់ទាក់ទងជាមួយ Telegram API

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * ✅ មុខងារបញ្ជាក់ការបង់ប្រាក់ និងផ្ញើសារទៅអតិថិជន
     */
    public function confirmPayment(Order $order)
    {
        // 1. Update ស្ថានភាពក្នុង Database
        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing'
        ]);

        // 2. 🚀 ផ្ញើសារដំណឹងទៅកាន់ Telegram របស់អតិថិជន
        $this->sendTelegramNotificationToCustomer($order);

        return redirect()->back()->with('success', 'ការបង់ប្រាក់ត្រូវបានបញ្ជាក់ និងជូនដំណឹងទៅអតិថិជនរួចរាល់!');
    }

    /**
     * 🤖 មុខងារសម្រាប់ផ្ញើសារទៅកាន់ Telegram អតិថិជន
     */
    private function sendTelegramNotificationToCustomer($order)
    {
        $token = env('TELEGRAM_BOT_TOKEN'); // ប្រើ Token ក្នុង .env ដូចគ្នា
        $user = $order->user;

        // ឆែកមើលថាតើអតិថិជនបានភ្ជាប់ Telegram Chat ID ក្នុង Profile ឬនៅ
        if ($user && $user->telegram_chat_id) {
            $message = "🎉 *ការបង់ប្រាក់ត្រូវបានបញ្ជាក់!* \n\n";
            $message .= "📦 *លេខកុម្ម៉ង់:* #" . str_pad($order->id, 4, '0', STR_PAD_LEFT) . "\n";
            $message .= "✅ *ស្ថានភាព:* បានបង់ប្រាក់រួចរាល់ (Paid)\n";
            $message .= "🚚 *ស្ថានភាពអីវ៉ាន់:* កំពុងរៀបចំវេចខ្ចប់\n\n";
            $message .= "អរគុណសម្រាប់ការគាំទ្រហាង *Khmer Beauty* របស់យើង! 🙏";

            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $user->telegram_chat_id,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ]);
        }
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->route('orders.index')->with('success', 'ស្ថានភាពការកុម្ម៉ង់ត្រូវបានកែប្រែ!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'ការកុម្ម៉ង់ត្រូវបានលុបចេញពីប្រព័ន្ធ!');
    }
}