<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // 1. បង្ហាញតារាង Suppliers
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    // 2. បង្ហាញ Form បង្កើតថ្មី
    public function create()
    {
        return view('admin.suppliers.create');
    }

    // 3. រក្សាទុកទិន្នន័យ (Store)
   public function store(Request $request)
{
    // 1. ពិនិត្យឈ្មោះ
    $request->validate(['name' => 'required']);

    // 2. បង្កើតទិន្នន័យ (យកទាំងអស់ពី Form)
    \App\Models\Supplier::create($request->all());

    // 3. ត្រឡប់ទៅតារាងវិញ
    return redirect()->route('suppliers.index')->with('success', 'Supplier added!');
}

    // 4. បង្ហាញ Form កែប្រែ (Edit)
    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    // 5. អាប់ដេតទិន្នន័យ (Update)
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
        ]);

        $supplier->update($request->all());

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully!');
    }

    // 6. លុបទិន្នន័យ (Delete)
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier deleted successfully!');
    }
}