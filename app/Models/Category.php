<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    
    // ត្រូវតែមានបន្ទាត់នេះ ទើបអាច Save ឈ្មោះបាន
    protected $fillable = ['name']; 
}