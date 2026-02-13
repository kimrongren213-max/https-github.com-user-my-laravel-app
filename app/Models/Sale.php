<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    // ✅ ប្រើ Fillable ដើម្បីកំណត់ field ដែលអាចបញ្ជូលទិន្នន័យបាន
    protected $fillable = [
        'invoice_number', 
        'user_id', 
        'total_amount', 
        'discount', 
        'final_total', 
        'payment_type'
    ];

    // ✅ ទំនាក់ទំនងទៅ SaleDetail (One Sale has Many Details)
    // ត្រូវដាក់ Function នៅក្នុង Class (មុនសញ្ញា } បិទបញ្ចប់)
    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    // ✅ ទំនាក់ទំនងទៅ User (One Sale belongs to User/Cashier)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 
// 🛑 សញ្ញា } បិទបញ្ចប់ Class ត្រូវនៅខាងក្រោមគេបង្អស់