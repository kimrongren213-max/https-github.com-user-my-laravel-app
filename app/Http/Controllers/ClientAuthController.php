<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Member; // កុំភ្លេចហៅ Model Member

class ClientAuthController extends Controller
{
    // 1. បង្ហាញផ្ទាំង Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. ដំណើរការ Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // បញ្ជូនទៅកាន់ទំព័រដែលគាត់ចង់ទៅ (ឧ. Add to Cart) ឬទៅ Home
            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'អ៊ីមែល ឬលេខសម្ងាត់មិនត្រឹមត្រូវ។',
        ])->onlyInput('email');
    }

    // 3. បង្ហាញផ្ទាំង Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. ដំណើរការ Register (បង្កើត User + Member)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed', // ត្រូវការ password_confirmation field
            'phone' => 'nullable|string|max:20',
        ]);

        // ក. បង្កើត User Login
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'role' => 'customer', // បើមាន Column Role
        ]);

        // ខ. បង្កើត Member (សម្រាប់ Admin មើលឃើញ)
        Member::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // គ. Login ភ្លាមៗបន្ទាប់ពីចុះឈ្មោះ
        Auth::login($user);

        return redirect()->route('home')->with('success', 'ចុះឈ្មោះជោគជ័យ! សូមស្វាគមន៍មកកាន់ Khmer Beauty');
    }

    // 5. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}