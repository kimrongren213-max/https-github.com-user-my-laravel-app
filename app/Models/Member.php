<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // កំណត់ឈ្មោះ Table (ការពារកុំឱ្យ Laravel រកមិនឃើញ)
    protected $table = 'members';

    // អនុញ្ញាតឱ្យ Save ទិន្នន័យចូលក្នុង Field ទាំងនេះ
    protected $fillable = [
        'name', 
        'email', 
        'phone',
        'points' // ✅ បន្ថែម points ដើម្បីសន្សំពិន្ទុបាន
    ];

    // ✅ បន្ថែម Function នេះសម្រាប់ Member Report
    public function members()
    {
        // 1. ទាញទិន្នន័យសមាជិក (អាចដាក់លក្ខខណ្ឌ Filter តាមចិត្ត)
        $members = Member::latest()->paginate(10);

        // 2. គណនាស្ថិតិខ្លះៗ (ឧទាហរណ៍)
        $totalMembers = Member::count();
        $newMembersThisMonth = Member::whereMonth('created_at', now()->month)->count();

        // 3. បញ្ជូនទៅ View (ប្រើ compact('members') ជំនួស reports)
        return view('admin.reports.members', compact('members', 'totalMembers', 'newMembersThisMonth'));
    }
}