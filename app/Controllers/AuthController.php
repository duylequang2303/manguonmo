<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->view('auth/login', ['title' => 'Đăng nhập']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            Session::flash('error', 'Vui lòng nhập email và mật khẩu.');
            $this->redirect('/login');
        }

        $user = (new User())->verify($email, $password);
        if (!$user) {
            Session::flash('error', 'Email hoặc mật khẩu không đúng.');
            $this->redirect('/login');
        }

        Auth::login($user);
        Session::flash('success', 'Đăng nhập thành công.');

        if ($user['role'] === 'admin') {
            $this->redirect('/admin');
        }
        $this->redirect('/');
    }

    public function showRegister(): void
    {
        $this->view('auth/register', ['title' => 'Đăng ký']);
    }

    public function register(): void
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($name === '' || $email === '' || $password === '') {
            Session::flash('error', 'Vui lòng nhập đầy đủ thông tin bắt buộc.');
            $this->redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Email không hợp lệ.');
            $this->redirect('/register');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Mật khẩu tối thiểu 6 ký tự.');
            $this->redirect('/register');
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Xác nhận mật khẩu không khớp.');
            $this->redirect('/register');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Session::flash('error', 'Email đã được sử dụng.');
            $this->redirect('/register');
        }

        $id = $userModel->register($name, $email, $password, $phone, $address);
        $user = $userModel->find($id);
        Auth::login($user);
        Session::flash('success', 'Đăng ký thành công.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Đã đăng xuất.');
        $this->redirect('/');
    }
}
