<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // <--- Import Models
use App\Models\Position;
use App\Models\Supplier;

class SettingController extends Controller
{
    public function index()
{
    $categories = Category::latest()->get();
    $positions = Position::latest()->get();
    $totalSuppliers = Supplier::count();

    return view('admin.settings.index', compact('categories', 'positions', 'totalSuppliers'));
}
}