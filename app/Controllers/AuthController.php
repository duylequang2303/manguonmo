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
        $this->view('auth/login', ['title' => 'Dang nhap']);
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            Session::flash('error', 'Vui long nhap email va mat khau.');
            $this->redirect('/login');
        }

        $user = (new User())->verify($email, $password);
        if (!$user) {
            Session::flash('error', 'Email hoac mat khau khong dung.');
            $this->redirect('/login');
        }

        Auth::login($user);
        Session::flash('success', 'Dang nhap thanh cong.');

        if ($user['role'] === 'admin') {
            $this->redirect('/admin');
        }
        $this->redirect('/');
    }

    public function showRegister(): void
    {
        $this->view('auth/register', ['title' => 'Dang ky']);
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
            Session::flash('error', 'Vui long nhap day du thong tin bat buoc.');
            $this->redirect('/register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Email khong hop le.');
            $this->redirect('/register');
        }

        if (strlen($password) < 6) {
            Session::flash('error', 'Mat khau toi thieu 6 ky tu.');
            $this->redirect('/register');
        }

        if ($password !== $confirm) {
            Session::flash('error', 'Xac nhan mat khau khong khop.');
            $this->redirect('/register');
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            Session::flash('error', 'Email da duoc su dung.');
            $this->redirect('/register');
        }

        $id = $userModel->register($name, $email, $password, $phone, $address);
        $user = $userModel->find($id);
        Auth::login($user);
        Session::flash('success', 'Dang ky thanh cong.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        Auth::logout();
        Session::flash('success', 'Da dang xuat.');
        $this->redirect('/');
    }
}
