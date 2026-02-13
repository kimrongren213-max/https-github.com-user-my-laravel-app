<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // ✅ កំណត់ Column ទាំងឡាយណាដែលអនុញ្ញាតឱ្យបញ្ចូលទិន្នន័យ
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'total_amount',
        'payment_method',
        'payment_receipt',
        'paypal_order_id',
        'payment_status',
        'status'
    ];

    /**
     * ទំនាក់ទំនងទៅកាន់ Order Items (ទំនិញក្នុងវិក្កយបត្រ)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * ទំនាក់ទំនងទៅកាន់ User (អ្នកទិញ)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}