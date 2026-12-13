<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TopupOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->is_admin
                ? redirect()->route('admin.orders.index')
                : redirect()->route('customer.history');
        }

        return view('customer.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_admin' => false,
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('customer.history')
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->is_admin
                ? redirect()->route('admin.orders.index')
                : redirect()->route('customer.history');
        }

        return view('customer.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->is_admin) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Gunakan halaman login admin untuk akun ini.',
                ])
                ->onlyInput('email');
        }

        return redirect()->route('customer.history');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function history(): View|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()
                ->route('customer.login')
                ->with('message', 'Silakan login untuk melihat riwayat transaksi.');
        }

        if (Auth::user()->is_admin) {
            return redirect()->route('admin.orders.index');
        }

        $orders = TopupOrder::with('game')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.history', compact('orders'));
    }
}
