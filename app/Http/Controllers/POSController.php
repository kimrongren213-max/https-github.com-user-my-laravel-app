<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class POSController extends Controller
{
    // A. List Products & Promotion
    public function index()
    {
        // ទាញយកតែទំនិញដែលមានស្តុក (qty > 0)
        // ចំណាំ៖ ខ្ញុំប្រើ 'qty' ព្រោះ Database របស់អ្នកឈ្មោះ qty (យោងតាម Error មុនរបស់អ្នក)
        $products = Product::where('qty', '>', 0)->latest()->get();
        return view('admin.pos.index', compact('products'));
    }

    // B. Add Sale (លក់ចេញ)
    public function store(Request $request)
    {
        $request->validate([
            'cart' => 'required|array|min:1',
            'received_amount' => 'required|numeric',
        ]);

        try {
            DB::beginTransaction();

            // 1. គណនាលុយ
            $subtotal = 0;
            foreach ($request->cart as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }
            $discount = $request->discount ?? 0;
            $finalTotal = $subtotal - $discount;

            // 2. បង្កើត Sale Header
            $sale = Sale::create([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'user_id' => Auth::id() ?? 1,
                'total_amount' => $subtotal,
                'discount' => $discount,
                'final_total' => $finalTotal,
                'payment_type' => $request->payment_method ?? 'cash',
            ]);

            // 3. បញ្ចូល Sale Details & កាត់ស្តុក
            foreach ($request->cart as $item) {
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                // កាត់ស្តុក
                $product = Product::find($item['id']);
                if ($product) {
                    $product->decrement('qty', $item['qty']); // កាត់ចំនួនក្នុងស្តុក

                    // កត់ត្រាចូល StockTransaction (ដើម្បីដឹងថាបាត់ទៅណា)
                    StockTransaction::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id() ?? 1,
                        'type' => 'out', // លក់ចេញ
                        'qty' => $item['qty'],
                        'note' => 'POS Sale #' . $sale->invoice_number
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Sale successful!']);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}