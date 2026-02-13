<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
{
    // 1. ពិនិត្យថាបានបញ្ចូលឈ្មោះឬនៅ?
    $request->validate(['name' => 'required']);

    // 2. បង្កើតទិន្នន័យ
    \App\Models\Category::create(['name' => $request->name]);

    // 3. ត្រឡប់ទៅ Settings វិញ
    return redirect()->route('settings.index')->with('success', 'Category added!');
}
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = ['name' => $request->name];

        // Logic ប្តូររូបភាព (បើមាន)
        if ($request->hasFile('image')) {
            // លុបរូបចាស់
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            // ដាក់រូបថ្មី
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        // ✅ Redirect ទៅ Settings វិញ (ដើម្បីកុំឱ្យបាត់ Context)
        return redirect()->route('settings.index')->with('success', 'Category updated successfully!');
    }

    // ✅ Fix: បញ្ចូលគ្នាឱ្យនៅសល់ destroy តែមួយ
    public function destroy(Category $category)
    {
        // 1. លុបរូបភាពចោលសិន (បើមាន)
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        // 2. លុបទិន្នន័យពី Database
        $category->delete();

        // 3. Redirect ត្រឡប់ក្រោយ (Back) 
        // ប្រើ back() ល្អជាង ដើម្បីឱ្យវាដំណើរការទាំងនៅទំព័រ Settings និងទំព័រផ្សេងទៀត
        return back()->with('success', 'Category deleted successfully!');
    }
}