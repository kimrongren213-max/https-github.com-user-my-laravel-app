<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member; // ១. ហៅ Model Member មកប្រើ
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'], // បន្ថែមលេខទូរស័ព្ទបើមាន
        ]);

        // ១. បង្កើត User (សម្រាប់ Login)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // ២. បង្កើត Member (សម្រាប់ Admin មើលឃើញ)
        // កូដនេះនឹងយកទិន្នន័យពី User ទៅដាក់ចូល Table members
        Member::create([
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $request->phone ?? null, // ដាក់លេខទូរស័ព្ទបើមាន
            // 'user_id' => $user->id, // បើ Table members មាន user_id ដាក់វាផង
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('home')); // ត្រឡប់ទៅទំព័រដើមវិញ
    }
}