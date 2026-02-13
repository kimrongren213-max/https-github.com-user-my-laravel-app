<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\User; // <--- ត្រូវបន្ថែម Model User នៅទីនេះ
use Illuminate\Support\Facades\DB;
use App\Models\Member; // ✅ កុំភ្លេច Import Member Model

class ReportController extends Controller
{
    // 1. ទំព័រដើម Reports (Dashboard)
    public function index() {
        return view('admin.reports.index');
    }

    // 2. MEMBERS REPORT (កែសម្រួល៖ បន្ថែមថ្មីដើម្បីដោះស្រាយ Error)
    public function membersReport() {
        // ទាញយកទិន្នន័យសមាជិក (User ដែលមាន role = customer)
        $members = User::where('role', 'customer')->latest()->paginate(15);
        
        // ស្ថិតិ
        $totalMembers = User::where('role', 'customer')->count();
        $newMembersThisMonth = User::where('role', 'customer')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // បញ្ជូនទៅកាន់ View
        return view('admin.reports.members', compact('members', 'totalMembers', 'newMembersThisMonth'));
    }

    // មុខងារ Export (ដាក់កុំឱ្យ Error Route)
    public function exportExcel() {
        return back()->with('success', 'Excel export coming soon!');
    }

    public function exportPDF() {
        return back()->with('success', 'PDF export coming soon!');
    }

    // 3. SALES REPORT
    public function sales(Request $request) {
        $sales = Sale::latest()->paginate(10);
        $totalSales = Sale::sum('total_amount');
        $todaySales = Sale::whereDate('created_at', today())->sum('total_amount');

        return view('admin.reports.sales', compact('sales', 'totalSales', 'todaySales'));
    }

    // 4. STOCK REPORT
    public function stock() {
        $products = Product::orderBy('qty', 'asc')->paginate(15);
        $lowStockCount = Product::where('qty', '<', 10)->count();
        $totalStockValue = Product::sum(DB::raw('qty * cost_price'));

        return view('admin.reports.stock', compact('products', 'lowStockCount', 'totalStockValue'));
    }

    // 5. TRANSACTIONS REPORT
    public function transactions(Request $request) {
        // ពិនិត្យមើលថាតើមាន Model StockTransaction ឬនៅ? បើមិនទាន់មាន Comment កូដខាងក្រោមសិន
        $query = StockTransaction::with(['product', 'user'])->latest();

        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        $transactions = $query->paginate(15);

        return view('admin.reports.transactions', compact('transactions'));
    }
}