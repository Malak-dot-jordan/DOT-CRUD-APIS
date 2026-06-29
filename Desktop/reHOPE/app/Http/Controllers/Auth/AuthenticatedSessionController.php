<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // تسجيل الدخول والتحقق
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // ✅ تحديث last_visit للمريض بعد تسجيل الدخول
        if ($user->role === 'patient') {
            // إذا المريض ما عنده سجل، نعمله
            $patient = $user->patient ?? \App\Models\Patient::create([
                'user_id' => $user->id,
            ]);

            // نحدث وقت آخر زيارة
            $patient->update(['last_visit' => now()]);

            // تسجيل في اللوق (للتأكد)
            \Log::info('✅ Updated last visit for patient user_id: ' . $user->id);
        }

        // ✅ إعادة التوجيه حسب الدور
        switch ($user->role) {
            case 'patient':
                return redirect()->intended('/patient');
            case 'doctor':
                return redirect()->intended('/doctor');
            case 'company':
                return redirect()->intended('/company');
            case 'volunteer':
                return redirect()->intended('/volunteer');
            case 'admin':
                return redirect()->intended('/admin');
            default:
                return redirect()->intended('/home');
        }
    }



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
