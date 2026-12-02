<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Services\Cart;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login', ['title' => 'Đăng nhập']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Vui lòng nhập email và mật khẩu.',
            'password.required' => 'Vui lòng nhập email và mật khẩu.',
        ]);

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email hoặc mật khẩu không đúng.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->flash('success', 'Đăng nhập thành công.');

        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('home');
    }

    public function showRegister(): View
    {
        return view('auth.register', ['title' => 'Đăng ký']);
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.',
            'email.required' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email đã được sử dụng.',
            'password.required' => 'Vui lòng nhập đầy đủ thông tin bắt buộc.',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'phone' => $data['phone'] ?? '',
            'address' => $data['address'] ?? '',
            'role' => User::ROLE_CUSTOMER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->flash('success', 'Đăng ký thành công.');

        return redirect()->route('home');
    }

    public function logout(Request $request): RedirectResponse
    {
        $cart = (array) $request->session()->get(Cart::SESSION_KEY, []);

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Giỏ hàng lưu trong session nên invalidate() sẽ xoá mất, phải đưa lại vào session mới.
        if ($cart !== []) {
            $request->session()->put(Cart::SESSION_KEY, $cart);
        }

        $request->session()->flash('success', 'Đã đăng xuất.');

        return redirect()->route('home');
    }
}
