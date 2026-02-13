<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Import Model ដែលអ្នកមាន
use App\Models\Product; 
use App\Models\Order; 
use App\Models\User; 
// use App\Models\Sale; (បើអ្នកប្រើ Sale ជំនួស Order)

class DashboardController extends Controller
{
    public function index()
    {
        // 1. រាប់ចំនួនទំនិញទាំងអស់
        $totalProducts = Product::count();

        // 2. រាប់ចំនួន Order និង សរុបលុយ
        // (បើអ្នកប្រើ table "sales" សូមប្តូរពី Order ទៅ Sale)
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount'); // កែ 'total_amount' តាម field ក្នុង database របស់អ្នក

        // 3. រាប់ចំនួនសមាជិក (Customer)
        $totalMembers = User::where('role', 'customer')->count();

        // 4. ទាញយក Order ថ្មីៗចុងក្រោយ 5
        $recentOrders = Order::latest()->take(5)->get();

        // 5. បញ្ជូនទិន្នន័យទៅ View
        return view('admin.dashboard', compact(
            'totalProducts', 
            'totalOrders', 
            'totalRevenue', 
            'totalMembers',
            'recentOrders'
        ));
    }
}