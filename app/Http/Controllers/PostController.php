<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // ១. កុំភ្លេចហៅ Model Product
use App\Models\Promotion; // ហៅ Model Promotion
class PostController extends Controller
{
    // ២. បង្ហាញនៅ Page Home (ទាញយកផលិតផលថ្មីៗ ៨ មុខ)
    public function home()
    {
        $products = Product::latest()->take(8)->get(); 
        return view('home', compact('products'));
    }

    // ៣. បង្ហាញនៅ Page Shop (បង្ហាញផលិតផលទាំងអស់)
    public function index()
    {
        $products = Product::latest()->paginate(12); // ដាក់ Pagination (១២ មុខក្នុងមួយទំព័រ)
        return view('client.products', compact('products')); 
        // បញ្ជាក់៖ ត្រូវប្រាកដថាអ្នកមាន file view ឈ្មោះ 'client.products' ឬ 'user.products'
    }
public function promotions()
    {
        // ឥឡូវនេះវានឹងស្គាល់ Promotion ហើយ
        $promotions = Promotion::latest()->get(); 
        return view('client.promotions', compact('promotions'));
    }
}