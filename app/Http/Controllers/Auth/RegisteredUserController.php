<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /* Display the registration view. */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'in:user,admin'],
            'admin_code' => ['nullable', 'string'], 
        ]);

        
        $wantsAdmin = $request->input('role') === 'admin';

        if ($wantsAdmin) {
            
            $configuredCode = env('ADMIN_REGISTER_CODE', 'CHANGE_ME');
            if ($request->input('admin_code') !== $configuredCode) {
                return back()
                    ->withErrors(['admin_code' => 'Invalid admin code.'])
                    ->withInput();
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $wantsAdmin, 
        ]);

        event(new Registered($user));
        Auth::login($user);

        // Redirect based on role
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome, admin!');
        }

        return redirect()->route('profile')->with('success', 'Registration successful!');
    }
}
