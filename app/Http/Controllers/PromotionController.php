<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // ✅ ត្រូវការ Class នេះដើម្បីលុបរូបភាព

class PromotionController extends Controller
{
    public function index() {
        $promotions = Promotion::latest()->paginate(10);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create() {
        return view('admin.promotions.create');
    }

    // ✅ Function Store (កែសម្រួលថ្មី)
    public function store(Request $request) {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'discount' => 'required|numeric|min:0', // ប្រើ discount ជំនួស discount_percentage
            'type' => 'required|in:percent,fixed',  // ត្រូវមាន Type
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048', // រូបភាព (Max 2MB)
        ]);

        // 2. ទទួលទិន្នន័យទាំងអស់
        $data = $request->all();

        // 3. Upload រូបភាព (បើមាន)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        // 4. Save ចូល Database
        Promotion::create($data);

        return redirect()->route('promotions.index')->with('success', 'Promotion created successfully!');
    }

    public function edit(Promotion $promotion) {
        return view('admin.promotions.edit', compact('promotion'));
    }

    // ✅ Function Update (កែសម្រួលថ្មី)
    public function update(Request $request, Promotion $promotion) {
        // 1. Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'discount' => 'required|numeric|min:0',
            'type' => 'required|in:percent,fixed',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        // 2. ពិនិត្យមើលរូបភាពថ្មី
        if ($request->hasFile('image')) {
            // លុបរូបចាស់ចោល (បើមាន)
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            // Upload រូបថ្មី
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }

        // 3. Update ទិន្នន័យ
        $promotion->update($data);

        return redirect()->route('promotions.index')->with('success', 'Promotion updated successfully!');
    }

    // ✅ Function Destroy (កែសម្រួលថ្មី)
    public function destroy(Promotion $promotion) {
        // លុបរូបភាពចេញពី Folder មុននឹងលុបទិន្នន័យ
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }
        
        $promotion->delete();
        return back()->with('success', 'Promotion deleted successfully!');
    }
}