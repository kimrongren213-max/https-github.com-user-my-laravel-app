<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // កំណត់ឈ្មោះ Table ឱ្យច្បាស់ (ការពារកុំឱ្យខុស)
    protected $table = 'employees';

    protected $fillable = [
        'name', 
        'position_id', 
        'phone', 
        'email', 
        'start_date', 
        'image'
    ];

    /**
     * Relationship: បុគ្គលិកម្នាក់ ស្ថិតក្នុង Position មួយ (BelongsTo)
     */
    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Relationship: បុគ្គលិកម្នាក់ មានការវត្តមានច្រើនដង (HasMany)
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}