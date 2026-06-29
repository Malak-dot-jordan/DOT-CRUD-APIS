<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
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
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:patient,doctor,volunteer,company,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        switch ($request->role) {
            case 'patient':
                \App\Models\Patient::create(['user_id' => $user->id]);
                break;
            case 'doctor':
                \App\Models\Doctor::create(['user_id' => $user->id]);
                break;
//            case 'volunteer':
//                \App\Models\Volunteer::create(['user_id' => $user->id]);
//                break;
            case 'company':
                \App\Models\Company::create(['user_id' => $user->id]);
                break;}
        event(new Registered($user));

        Auth::login($user);
        return redirect($this->redirectTo($user));

//        return redirect(RouteServiceProvider::HOME);
    }
    protected function redirectTo($user)
    {
        switch ($user->role) {
            case 'doctor':
                return '/doctor';
            case 'patient':
                return '/patient';
            case 'company':
                return '/company';
            case 'volunteer':
                return '/volunteer';
            case 'admin':
                return '/admin';
            default:
                return '/';
        }
    }
}
