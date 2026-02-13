<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    use HasFactory;

    // ✅ កំណត់ Field ដែលអាចបញ្ចូលទិន្នន័យបាន
    protected $fillable = [
        'sale_id',      // លេខសម្គាល់វិក្កយបត្រ
        'product_id',   // លេខសម្គាល់ទំនិញ
        'qty',          // ចំនួនទិញ
        'price',        // តម្លៃលក់ (នៅពេលនោះ)
        'subtotal'      // តម្លៃសរុប (qty * price)
    ];

    // ✅ ទំនាក់ទំនងទៅ Sale (វិក្កយបត្រ)
    // SaleDetail មួយ ជារបស់ Sale តែមួយប៉ុណ្ណោះ
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // ✅ ទំនាក់ទំនងទៅ Product (ទំនិញ)
    // SaleDetail មួយ គឺសំដៅលើ Product មួយ
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}