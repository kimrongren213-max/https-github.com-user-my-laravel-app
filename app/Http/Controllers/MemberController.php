<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
        ]);

        Member::create($request->only(['name','email','phone']));
        return redirect()->route('members.index')->with('success','Member created successfully.');
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => "required|email|unique:members,email,{$member->id}",
            'phone' => 'nullable|string|max:20',
        ]);

        $member->update($request->only(['name','email','phone']));
        return redirect()->route('members.index')->with('success','Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('success','Member deleted successfully.');
    }
}
