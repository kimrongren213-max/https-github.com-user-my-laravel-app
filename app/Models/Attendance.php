<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // កំណត់ឈ្មោះ Table (មិនដាក់ក៏បាន ព្រោះ Laravel ស្គាល់ស្វ័យប្រវត្តិ)
    protected $table = 'attendances';

    // អនុញ្ញាតឱ្យសរសេរទិន្នន័យចូលក្នុង Field ទាំងនេះ
    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'status',
    ];

    /**
     * Relationship: Attendance មួយ ជារបស់ Employee តែម្នាក់ (BelongsTo)
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}